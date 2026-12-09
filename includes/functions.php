<?php
/**
 * ROCK GYM — shared helpers: escaping, CSRF, honeypot, rate limiting,
 * validation, storage (JSON file / MySQL via PDO) and email notifications.
 */

/* ── Output escaping ─────────────────────────────────────────────────────── */

function e(?string $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money(int|float $amount): string {
    return rg('currency') . ' ' . number_format((float) $amount);
}

/* ── CSRF ────────────────────────────────────────────────────────────────── */

function csrf_token(): string {
    if (empty($_SESSION['rg_csrf'])) {
        $_SESSION['rg_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['rg_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool {
    return is_string($token) && !empty($_SESSION['rg_csrf']) && hash_equals($_SESSION['rg_csrf'], $token);
}

function csrf_rotate(): void {
    $_SESSION['rg_csrf'] = bin2hex(random_bytes(32));
}

/* ── Honeypot (bots fill hidden fields; humans never see them) ───────────── */

function honeypot_field(): string {
    return '<input type="text" name="website" value="" aria-hidden="true" tabindex="-1" autocomplete="off" class="hp-field">';
}

function honeypot_caught(array $post): bool {
    return !empty($post['website'] ?? '');
}

/* ── Rate limiting (file-based, per bucket + client fingerprint) ───────────
   Kept in data/ratelimits.json (falls back to the system temp dir) so the
   limit survives cookie drops and works across sessions. */
function rate_limit_file(): string {
    $dir = rg('data_dir');
    if (is_dir($dir) && is_writable($dir)) {
        return $dir . '/ratelimits.json';
    }
    return sys_get_temp_dir() . '/rg_ratelimits.json';
}

function rate_limit_key(string $bucket): string {
    return hash('sha256', $bucket . '|' . client_fp());
}

function rate_limit_read(): array {
    $data = json_file_read(rate_limit_file());
    return is_array($data) ? $data : [];
}

function rate_limit_check(string $bucket, array $limit): bool {
    $key  = rate_limit_key($bucket);
    $now  = time();
    $hits = [];
    foreach (rate_limit_read() as $k => $times) {
        $fresh = array_values(array_filter((array) $times, fn($t) => ($now - (int) $t) < (int) $limit['window']));
        if ($fresh) $hits[$k] = $fresh; // pruned copy, written back on hit
    }
    return count($hits[$key] ?? []) < (int) $limit['max'];
}

function rate_limit_hit(string $bucket): void {
    $key  = rate_limit_key($bucket);
    $now  = time();
    $hits = rate_limit_read();
    $window = (int) (rg('rate_limit')['window'] ?? 600);
    $fresh = array_values(array_filter((array) ($hits[$key] ?? []), fn($t) => ($now - (int) $t) < $window));
    $fresh[] = $now;
    $hits[$key] = $fresh;
    try {
        json_file_write(rate_limit_file(), $hits, true);
    } catch (Throwable $e) {
        error_log('[Rock Gym] rate limit write failed: ' . $e->getMessage());
    }
}

function rate_limit_clear(string $bucket): void {
    $key = rate_limit_key($bucket);
    $hits = rate_limit_read();
    if (isset($hits[$key])) {
        unset($hits[$key]);
        try {
            json_file_write(rate_limit_file(), $hits, true);
        } catch (Throwable $e) { /* ignore */ }
    }
}

/* Client fingerprint — makes the rate limit per-browser, not global. */
function client_fp(): string {
    return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
}

/* ── Field validation & sanitising ───────────────────────────────────────── */

function clean_text(?string $v, int $max = 200): string {
    $v = trim((string) $v);
    $v = strip_tags($v);
    $v = preg_replace('/\s+/u', ' ', $v) ?? '';
    return mb_substr($v, 0, $max);
}

/** Accepts 07XX/01XX, +2547XX, 2547XX → returns "07XXXXXXXX" or null. */
function clean_phone_ke(?string $v): ?string {
    $v = preg_replace('/[\s\-\(\)\.]/', '', (string) $v);
    if (preg_match('/^(?:\+?254|0)([17]\d{8})$/', $v, $m)) {
        return '0' . $m[1];
    }
    return null;
}

function valid_email(?string $v): bool {
    $v = trim((string) $v);
    return $v !== '' && filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}

/* ── JSON / AJAX response helpers ────────────────────────────────────────── */

function wants_json(): bool {
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return str_contains($accept, 'application/json')
        || (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest')
        || (($_POST['ajax'] ?? '') === '1');
}

function json_exit(bool $ok, string $message, array $errors = [], int $code = 200, array $extra = []): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(
        ['ok' => $ok, 'message' => $message, 'errors' => $errors],
        $extra
    ), JSON_UNESCAPED_UNICODE);
    exit;
}

function redirect_with(string $url, array $params): never {
    header('Location: ' . $url . (str_contains($url, '?') ? '&' : '?') . http_build_query($params));
    exit;
}

/* ── Storage: bookings & messages (JSON file or MySQL) ───────────────────── */

function storage_is_mysql(): bool {
    return rg('storage') === 'mysql';
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $c = rg('mysql');
        $dsn = "mysql:host={$c['host']};dbname={$c['db']};charset={$c['charset']}";
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function json_file_read(string $file): array {
    if (!is_file($file)) return [];
    $fp = fopen($file, 'r');
    if (!$fp) return [];
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode((string) $raw, true);
    return is_array($data) ? $data : [];
}

function json_file_write(string $file, array $rows, bool $preserve_keys = false): void {
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    $fp = fopen($file, 'c+');
    if (!$fp) throw new RuntimeException('Cannot open data file for writing');
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($preserve_keys ? $rows : array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

function new_ref(): string {
    return 'RG-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function save_booking(array $rec): bool {
    try {
        if (storage_is_mysql()) {
            $sql = 'INSERT INTO bookings (ref, name, phone, email, plan, goal, level, wants_trainer, date, slot, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())';
            db()->prepare($sql)->execute([
                $rec['ref'], $rec['name'], $rec['phone'], $rec['email'], $rec['plan'],
                $rec['goal'], $rec['level'], $rec['wants_trainer'] ? 1 : 0, $rec['date'], $rec['slot'],
            ]);
        } else {
            $rows = json_file_read(rg('data_dir') . '/bookings.json');
            $rows[] = $rec;
            json_file_write(rg('data_dir') . '/bookings.json', $rows);
        }
        return true;
    } catch (Throwable $e) {
        error_log('[Rock Gym] save_booking failed: ' . $e->getMessage());
        return false;
    }
}

function save_message(array $rec): bool {
    try {
        if (storage_is_mysql()) {
            $sql = 'INSERT INTO messages (ref, name, phone, email, goal, message, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, NOW())';
            db()->prepare($sql)->execute([
                $rec['ref'], $rec['name'], $rec['phone'], $rec['email'], $rec['goal'], $rec['message'],
            ]);
        } else {
            $rows = json_file_read(rg('data_dir') . '/messages.json');
            $rows[] = $rec;
            json_file_write(rg('data_dir') . '/messages.json', $rows);
        }
        return true;
    } catch (Throwable $e) {
        error_log('[Rock Gym] save_message failed: ' . $e->getMessage());
        return false;
    }
}

/* Used by admin.php */
function fetch_bookings(int $limit = 200): array {
    if (storage_is_mysql()) {
        return db()->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT $limit")->fetchAll();
    }
    $rows = json_file_read(rg('data_dir') . '/bookings.json');
    usort($rows, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return array_slice($rows, 0, $limit);
}

function fetch_messages(int $limit = 200): array {
    if (storage_is_mysql()) {
        return db()->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT $limit")->fetchAll();
    }
    $rows = json_file_read(rg('data_dir') . '/messages.json');
    usort($rows, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return array_slice($rows, 0, $limit);
}

function delete_record(string $type, string $ref): bool {
    if (storage_is_mysql()) {
        $table = $type === 'booking' ? 'bookings' : 'messages';
        db()->prepare("DELETE FROM $table WHERE ref = ?")->execute([$ref]);
        return true;
    }
    $file = rg('data_dir') . '/' . ($type === 'booking' ? 'bookings.json' : 'messages.json');
    $rows = json_file_read($file);
    $rows = array_values(array_filter($rows, fn($r) => ($r['ref'] ?? '') !== $ref));
    json_file_write($file, $rows);
    return true;
}

/* ── Email notification ──────────────────────────────────────────────────────
   Uses PHP mail() by default. If your host needs SMTP (common on Kenyan
   shared hosting where mail() works but lands in spam), install PHPMailer:

     composer require phpmailer/phpmailer

   …then replace the mail() call below with the SMTP block (uncomment it). */
function notify_gym(string $subject, array $lines): bool {
    $to   = (string) rg('notify_email');
    $from = (string) rg('email_from');
    $body = "New activity on the Rock Gym website\n" . str_repeat('-', 44) . "\n";
    foreach ($lines as $k => $v) {
        $body .= str_pad($k . ':', 18) . $v . "\n";
    }
    $body .= str_repeat('-', 44) . "\nTime (Nairobi): " . date('d M Y, H:i') . "\n";

    $headers = [
        'From: Rock Gym Website <' . $from . '>',
        'Reply-To: ' . $from,
        'X-Mailer: PHP/' . phpversion(),
        'Content-Type: text/plain; charset=utf-8',
    ];

    /* ── SMTP / PHPMailer option (uncomment after installing PHPMailer) ──
    use PHPMailer\PHPMailer\PHPMailer;
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.yourdomain.co.ke';   // ✏️ SMTP host
    $mail->SMTPAuth   = true;
    $mail->Username   = 'website@yourdomain.co.ke';// ✏️
    $mail->Password   = 'your-email-password';     // ✏️
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->setFrom($from, 'Rock Gym Website');
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    return $mail->send();
    ──────────────────────────────────────────────────────────────────── */

    return @mail($to, $subject, $body, implode("\r\n", $headers));
}

/* ── Small view helpers ─────────────────────────────────────────────────── */

/** "Open today 5:30 am – 9:00 pm" built from the hours config. */
function hours_today(): string {
    $wd = (int) date('w'); // 0 Sunday … 6 Saturday
    foreach (rg('hours') as $h) {
        if (in_array($wd, $h['wd'], true)) {
            return $h['time'];
        }
    }
    return '';
}

/** Savings lines for the pricing ledger, computed from config prices. */
function plan_savings_lines(): array {
    $p = rg('plans');
    $daily = (int) $p['daily']['price'];
    $weekly = (int) $p['weekly']['price'];
    $monthly = (int) $p['monthly']['price'];
    $weeklySave = ($daily * 7) - $weekly;
    $perDay = (int) round($monthly / 30);
    return [
        'weekly_save'  => $weeklySave,
        'monthly_per_day' => $perDay,
        'weekly_full'  => $daily * 7,
    ];
}

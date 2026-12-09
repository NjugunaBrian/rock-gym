<?php
/**
 * ROCK GYM — admin.php
 * Password-protected dashboard for the gym owner: view bookings & messages,
 * delete records, log out. Access it at  https://your-domain/admin.php
 *
 * Passwords live in includes/config.php:
 *   • set 'admin_password_hash'  → php -r "echo password_hash('YOUR-PASSWORD', PASSWORD_DEFAULT);"
 *   • until a hash is set, the plain 'admin_password_fallback' is used.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Admin — Rock Gym, Nyeri Town';
$flash = '';
$flash_ok = false;

/* ── Login handling ────────────────────────────────────────────────────── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_POST['do'] ?? '') === 'login') {
    if (!csrf_verify($_POST['csrf'] ?? null)) {
        $flash = 'Session expired — please try again.';
    } elseif (!rate_limit_check('admin_' . client_fp(), rg('admin_rate_limit'))) {
        $flash = 'Too many attempts — wait a few minutes and try again.';
    } else {
        rate_limit_hit('admin_' . client_fp());
        $input = (string) ($_POST['password'] ?? '');
        $hash  = (string) rg('admin_password_hash');
        $ok = $hash !== ''
            ? password_verify($input, $hash)
            : hash_equals((string) rg('admin_password_fallback'), $input);
        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['rg_admin'] = true;
            $_SESSION['rg_admin_at'] = time();
            rate_limit_clear('admin_' . client_fp());
        } else {
            $flash = 'Wrong password — try again.';
        }
    }
}

/* ── Actions (delete) ──────────────────────────────────────────────────── */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && in_array($_POST['do'] ?? '', ['delete-booking', 'delete-message'], true)) {
    if (empty($_SESSION['rg_admin'])) {
        $flash = 'Please log in first.';
    } elseif (!csrf_verify($_POST['csrf'] ?? null)) {
        $flash = 'Session expired — action cancelled.';
    } else {
        $ref = clean_text($_POST['ref'] ?? '', 24);
        delete_record($_POST['do'] === 'delete-booking' ? 'booking' : 'message', $ref);
        $flash_ok = true;
        $flash = 'Deleted ' . $ref . '.';
    }
}

/* ── Logout ────────────────────────────────────────────────────────────── */
if (isset($_GET['logout'])) {
    unset($_SESSION['rg_admin'], $_SESSION['rg_admin_at']);
    header('Location: admin.php');
    exit;
}

/* Idle timeout after 2 hours */
if (!empty($_SESSION['rg_admin']) && (time() - (int) ($_SESSION['rg_admin_at'] ?? 0)) > 7200) {
    unset($_SESSION['rg_admin']);
}

$logged_in = !empty($_SESSION['rg_admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
<style>
    /* small admin-only additions (main design tokens come from style.css) */
    .admin-top { margin-bottom: 2rem; }
    .admin-top p { color: var(--brown-soft); margin-top: .3rem; }
</style>
</head>
<body class="admin-page">

<div class="admin-wrap">
    <?php if (!$logged_in): ?>

        <!-- ── Login ─────────────────────────────────────────────────────── -->
        <div class="admin-card admin-login">
            <h1 class="admin-title">Rock Gym <em>admin</em></h1>
            <p class="admin-sub">Owner access only — bookings and messages.</p>
            <?php if ($flash): ?>
                <p class="form-banner form-banner--err" role="alert" style="margin:1.2rem 0 0"><?= e($flash) ?></p>
            <?php endif; ?>
            <form class="form form--cream" method="post" action="admin.php" style="margin-top:1.6rem">
                <?= csrf_field() ?>
                <input type="hidden" name="do" value="login">
                <div class="form__field">
                    <label for="admin-pass">Password</label>
                    <input type="password" id="admin-pass" name="password" autocomplete="current-password" required autofocus>
                </div>
                <button class="btn btn--primary" type="submit">Log in</button>
            </form>
            <p style="margin-top:1.6rem;font-size:.85rem;color:var(--brown-soft)">
                <a class="u-link" href="index.php">← Back to the website</a>
            </p>
        </div>

    <?php else: ?>

        <!-- ── Dashboard ─────────────────────────────────────────────────── -->
        <?php
        $bookings  = fetch_bookings();
        $messages  = fetch_messages();
        $new_b = count(array_filter($bookings, fn($r) => ($r['status'] ?? 'new') === 'new'));
        $new_m = count(array_filter($messages, fn($r) => ($r['status'] ?? 'new') === 'new'));
        ?>

        <div class="admin-bar">
            <div>
                <h1 class="admin-title">Bookings &amp; messages</h1>
                <p class="admin-sub">
                    <?= count($bookings) ?> booking<?= count($bookings) === 1 ? '' : 's' ?>
                    (<?= $new_b ?> new) · <?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?>
                    (<?= $new_m ?> new)
                </p>
            </div>
            <div style="display:flex;gap:1rem;align-items:center">
                <a class="btn btn--outline btn--sm" href="index.php">View site</a>
                <a class="btn btn--danger btn--sm" href="admin.php?logout=1">Log out</a>
            </div>
        </div>

        <?php if ($flash): ?>
            <p class="form-banner <?= $flash_ok ? 'form-banner--ok' : 'form-banner--err' ?>" role="status"><?= e($flash) ?></p>
        <?php endif; ?>

        <div class="admin-tables">

            <!-- Bookings -->
            <div class="admin-tablecard">
                <h2>Bookings</h2>
                <div class="table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ref</th><th>Received</th><th>Name</th><th>Phone</th>
                                <th>Plan</th><th>Start</th><th>Slot</th><th>Goal</th>
                                <th>Level</th><th>Trainer</th><th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$bookings): ?>
                            <tr><td colspan="11">No bookings yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= e($b['ref'] ?? '') ?></td>
                                <td><?= e($b['created_at'] ?? '') ?></td>
                                <td><?= e($b['name'] ?? '') ?></td>
                                <td><a href="tel:<?= e(substr($b['phone'] ?? '', 0, 1) === '0' ? '+254' . substr($b['phone'], 1) : $b['phone']) ?>"><?= e($b['phone'] ?? '') ?></a></td>
                                <td><span class="badge"><?= e($b['plan'] ?? '') ?></span></td>
                                <td><?= e($b['date'] ?? '') ?></td>
                                <td><?= e($b['slot'] ?? '') ?></td>
                                <td><?= e($b['goal'] ?? '') ?></td>
                                <td><?= e($b['level'] ?? '') ?></td>
                                <td><?= !empty($b['wants_trainer']) ? 'Yes' : '—' ?></td>
                                <td>
                                    <form method="post" action="admin.php" onsubmit="return confirm('Delete booking <?= e($b['ref'] ?? '') ?>?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="do" value="delete-booking">
                                        <input type="hidden" name="ref" value="<?= e($b['ref'] ?? '') ?>">
                                        <button class="btn btn--danger btn--sm" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Messages -->
            <div class="admin-tablecard">
                <h2>Messages</h2>
                <div class="table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Ref</th><th>Received</th><th>Name</th><th>Phone</th><th>Goal</th><th>Message</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php if (!$messages): ?>
                            <tr><td colspan="7">No messages yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($messages as $m): ?>
                            <tr>
                                <td><?= e($m['ref'] ?? '') ?></td>
                                <td><?= e($m['created_at'] ?? '') ?></td>
                                <td><?= e($m['name'] ?? '') ?></td>
                                <td><a href="tel:<?= e(substr($m['phone'] ?? '', 0, 1) === '0' ? '+254' . substr($m['phone'], 1) : $m['phone']) ?>"><?= e($m['phone'] ?? '') ?></a></td>
                                <td><?= e($m['goal'] ?? '') ?></td>
                                <td style="max-width:340px"><?= e($m['message'] ?? '') ?></td>
                                <td>
                                    <form method="post" action="admin.php" onsubmit="return confirm('Delete message <?= e($m['ref'] ?? '') ?>?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="do" value="delete-message">
                                        <input type="hidden" name="ref" value="<?= e($m['ref'] ?? '') ?>">
                                        <button class="btn btn--danger btn--sm" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>

</body>
</html>

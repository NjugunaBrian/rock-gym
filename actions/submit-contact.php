<?php
/**
 * ROCK GYM — Contact form handler (actions/submit-contact.php)
 * POST only · CSRF · honeypot · rate limiting · server-side validation
 * · storage: JSON file (default) or MySQL via PDO
 * · email notification via mail() (PHPMailer/SMTP option in functions.php)
 * · JSON response for fetch/AJAX, redirect back to index.php#contact otherwise.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

/* ── POST only ─────────────────────────────────────────────────────────── */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    if (wants_json()) json_exit(false, 'Method not allowed. Use POST.', [], 405);
    echo '<p style="font-family:Georgia,serif">This endpoint accepts POST submissions only. <a href="../index.php#contact">Back to the contact form</a>.</p>';
    exit;
}

$is_ajax = wants_json();

/* ── CSRF ──────────────────────────────────────────────────────────────── */
if (!csrf_verify($_POST['csrf'] ?? null)) {
    if ($is_ajax) json_exit(false, 'Your session expired — please refresh the page and try again.', [], 403);
    redirect_with('index.php', ['contact' => 'error', 'msg' => 'Your session expired — please try again.']);
}

/* ── Honeypot ──────────────────────────────────────────────────────────── */
if (honeypot_caught($_POST)) {
    if ($is_ajax) json_exit(true, 'Thank you — your message has been received.');
    redirect_with('index.php', ['contact' => 'success']);
}

/* ── Rate limiting: 5 messages / 10 minutes per browser ────────────────── */
$bucket = 'contact_' . client_fp();
if (!rate_limit_check($bucket, rg('rate_limit'))) {
    $msg = 'You have sent several messages already — please wait a few minutes, or call us on ' . rg('phone_display') . '.';
    if ($is_ajax) json_exit(false, $msg, [], 429);
    redirect_with('index.php', ['contact' => 'error', 'msg' => $msg]);
}
rate_limit_hit($bucket);

/* ── Validation ────────────────────────────────────────────────────────── */
$errors = [];

$name = clean_text($_POST['name'] ?? '', 120);
if (mb_strlen($name) < 2) {
    $errors['name'] = 'Please tell us your name.';
}

$phone = clean_phone_ke($_POST['phone'] ?? '');
if (!$phone) {
    $errors['phone'] = 'Use a Kenyan number, e.g. 0712 345 678 or 0110 000 111.';
}

$message = trim(strip_tags((string) ($_POST['message'] ?? '')));
$message = mb_substr(preg_replace('/\s+/u', ' ', $message) ?? '', 0, 2000);
if (mb_strlen($message) < 5) {
    $errors['message'] = 'Write us a short message (a sentence is enough).';
}

$goal = clean_text($_POST['goal'] ?? '', 60);
if (!in_array($goal, rg('goals'), true)) {
    $goal = rg('goals')[0];
}

if ($errors) {
    if ($is_ajax) json_exit(false, 'Please check the highlighted fields.', $errors, 422);
    redirect_with('index.php', ['contact' => 'error', 'msg' => reset($errors)]);
}

/* ── Save ──────────────────────────────────────────────────────────────── */
$ref = new_ref();
$rec = [
    'ref'        => $ref,
    'name'       => $name,
    'phone'      => $phone,
    'email'      => '',       // contact form has no email field by design
    'goal'       => $goal,
    'message'    => $message,
    'status'     => 'new',
    'created_at' => date('Y-m-d H:i:s'),
];

if (!save_message($rec)) {
    $msg = "We couldn't save your message — please call " . rg('phone_display') . " or WhatsApp us.";
    if ($is_ajax) json_exit(false, $msg, [], 500);
    redirect_with('index.php', ['contact' => 'error', 'msg' => $msg]);
}

/* ── Email notification (best-effort) ──────────────────────────────────── */
notify_gym("New message: {$name}", [
    'Reference' => $ref,
    'Name'      => $name,
    'Phone'     => $phone,
    'Goal'      => $goal,
    'Message'   => mb_substr($message, 0, 400),
]);

/* ── Respond ───────────────────────────────────────────────────────────── */
csrf_rotate();

if ($is_ajax) {
    json_exit(true, "Thank you, {$name} — your message is with us. We'll call or text you back the same day.");
}

redirect_with('index.php', ['contact' => 'success']);

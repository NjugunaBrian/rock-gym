<?php
/**
 * ROCK GYM — Booking form handler (actions/submit-booking.php)
 * POST only · CSRF · honeypot · rate limiting · full server-side validation
 * · storage: JSON file (default) or MySQL via PDO (schema.sql)
 * · email notification via mail() (PHPMailer/SMTP option in functions.php)
 * · responds as JSON for fetch/AJAX, or redirects for the no-JS fallback.
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

/* ── POST only ─────────────────────────────────────────────────────────── */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    if (wants_json()) json_exit(false, 'Method not allowed. Use POST.', [], 405);
    echo '<p style="font-family:Georgia,serif">This endpoint accepts POST submissions only. <a href="../booking.php">Back to the booking form</a>.</p>';
    exit;
}

$is_ajax = wants_json();

/* ── CSRF ──────────────────────────────────────────────────────────────── */
if (!csrf_verify($_POST['csrf'] ?? null)) {
    if ($is_ajax) json_exit(false, 'Your session expired — please refresh the page and try again.', [], 403);
    redirect_with('booking.php', ['booking' => 'error', 'msg' => 'Your session expired — please try again.']);
}

/* ── Honeypot: bots fill the hidden "website" field ──────────────────────
   We answer as if everything is fine, but store nothing. */
if (honeypot_caught($_POST)) {
    if ($is_ajax) json_exit(true, 'Thank you — your booking request has been received.');
    redirect_with('booking.php', ['booking' => 'success']);
}

/* ── Rate limiting: 5 bookings / 10 minutes per browser ────────────────── */
$bucket = 'booking_' . client_fp();
if (!rate_limit_check($bucket, rg('rate_limit'))) {
    $msg = 'Too many bookings from this device right now — please wait a few minutes, or WhatsApp us instead.';
    if ($is_ajax) json_exit(false, $msg, [], 429);
    redirect_with('booking.php', ['booking' => 'error', 'msg' => $msg]);
}
rate_limit_hit($bucket);

/* ── Validation ────────────────────────────────────────────────────────── */
$plans  = rg('plans');
$errors = [];

/* Plan */
$plan = strtolower(clean_text($_POST['plan'] ?? '', 20));
if (!isset($plans[$plan])) {
    $errors['plan'] = 'Choose a plan (daily, weekly or monthly).';
}

/* Date: today up to 90 days ahead */
$date = clean_text($_POST['date'] ?? '', 10);
$ts   = strtotime($date);
$today = strtotime(date('Y-m-d'));
if (!$date || !$ts || date('Y-m-d', $ts) !== $date) {
    $errors['date'] = 'Choose a valid start date.';
} elseif ($ts < $today) {
    $errors['date'] = 'The start date cannot be in the past.';
} elseif ($ts > strtotime('+90 days', $today)) {
    $errors['date'] = 'Please pick a date within the next 90 days.';
}

/* Slot */
$slot = clean_text($_POST['slot'] ?? '', 80);
if (!in_array($slot, rg('slots'), true)) {
    $errors['slot'] = 'Choose one of the listed time slots.';
}

/* Name */
$name = clean_text($_POST['name'] ?? '', 120);
if (mb_strlen($name) < 2) {
    $errors['name'] = 'Please tell us your name.';
}

/* Phone (Kenyan format → normalised to 07XXXXXXXX) */
$phone = clean_phone_ke($_POST['phone'] ?? '');
if (!$phone) {
    $errors['phone'] = 'Use a Kenyan number, e.g. 0712 345 678 or 0110 000 111.';
}

/* Email (optional) */
$email = clean_text($_POST['email'] ?? '', 160);
if ($email !== '' && !valid_email($email)) {
    $errors['email'] = "That email doesn't look right — or leave it empty.";
}

/* Goal + level */
$goal = clean_text($_POST['goal'] ?? '', 60);
if (!in_array($goal, rg('goals'), true)) {
    $goal = rg('goals')[0];
}
$level = clean_text($_POST['level'] ?? '', 20);
if (!in_array($level, rg('levels'), true)) {
    $level = 'Beginner';
}

$wants_trainer = (($_POST['wants_trainer'] ?? '') === '1');

if ($errors) {
    if ($is_ajax) json_exit(false, 'Please check the highlighted fields.', $errors, 422);
    $first = reset($errors);
    redirect_with('booking.php', ['booking' => 'error', 'msg' => $first]);
}

/* ── Save ──────────────────────────────────────────────────────────────── */
/* ── FUTURE M-PESA DARAJA INTEGRATION HOOK ─────────────────────────────────
   Payments are confirmed at the gym (cash or M-Pesa till), so nothing is
   charged here. To integrate M-Pesa Daraja (STK push / transaction status):
     1. Get Daraja credentials at developer.safaricom.co.ke (consumer key,
        secret, shortcode, passkey) and store them in includes/config.php
        (e.g. under 'mpesa' → 'daraja_key', 'daraja_secret', …).
     2. Right after save_booking() succeeds below, build the request:
          POST https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processRequest
        with BusinessShortCode, Timestamp (YYYYmmddHHiiss), Password
        = base64(shortcode + passkey), Amount = plan price, PhoneNumber
        = 254 + substr($phone, 1), CallBackURL
        = https://your-domain/actions/mpesa-callback.php.
     3. Add actions/mpesa-callback.php to receive the result and flip the
        booking status to 'paid' (bookings.status already has the column).
   ─────────────────────────────────────────────────────────────────────────── */
$ref = new_ref();
$rec = [
    'ref'           => $ref,
    'name'          => $name,
    'phone'         => $phone,
    'email'         => $email,
    'plan'          => $plan,
    'goal'          => $goal,
    'level'         => $level,
    'wants_trainer' => $wants_trainer,
    'date'          => $date,
    'slot'          => $slot,
    'status'        => 'new',
    'created_at'    => date('Y-m-d H:i:s'),
];

if (!save_booking($rec)) {
    $msg = "We couldn't save your booking — please call " . rg('phone_display') . " or WhatsApp us and we'll sort it out.";
    if ($is_ajax) json_exit(false, $msg, [], 500);
    redirect_with('booking.php', ['booking' => 'error', 'msg' => 'Could not save your booking — please call or WhatsApp us.']);
}

/* ── Email notification to the gym (best-effort) ───────────────────────── */
notify_gym("New booking: {$name} — {$plan} plan", [
    'Reference'     => $ref,
    'Name'          => $name,
    'Phone'         => $phone,
    'Email'         => $email !== '' ? $email : '—',
    'Plan'          => $plans[$plan]['label'] . ' (' . money($plans[$plan]['price']) . ')',
    'Start date'    => $date,
    'Time slot'     => $slot,
    'Goal'          => $goal,
    'Level'         => $level,
    'Wants trainer' => $wants_trainer ? 'Yes' : 'No',
]);

/* ── Respond ───────────────────────────────────────────────────────────── */
csrf_rotate(); // fresh token for the next form use

$when  = date('l, j F Y', strtotime($date));
$price = money($plans[$plan]['price']);

if ($is_ajax) {
    json_exit(true, 'Booking received — we will confirm your slot shortly.', [], 200, [
        'name' => $name,
        'ref'  => $ref,
    ]);
}

/* no-JS fallback: bounce back with the confirmation details in the URL */
redirect_with('booking.php', [
    'booking'   => 'success',
    'ref'       => $ref,
    'name'      => $name,
    'plan_label'=> $plans[$plan]['label'],
    'when'      => $when,
    'slot'      => $slot,
    'price'     => $price,
]);

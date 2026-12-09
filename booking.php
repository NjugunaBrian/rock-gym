<?php
/**
 * ROCK GYM — Booking page.
 * Every "Book" button lands here (?plan=daily|weekly|monthly pre-selects).
 * Client validation: assets/js/booking.js · Server validation: actions/submit-booking.php
 */
$page_id    = 'booking';
$page_title = 'Book a session — Rock Gym, Nyeri Town';
$extra_js   = 'assets/js/booking.js';
require_once __DIR__ . '/includes/header.php';

$plans = rg('plans');
$savings = plan_savings_lines();

/* Pre-select a plan from the query string (safe: must be one of the known keys). */
$requested = isset($_GET['plan']) ? strtolower((string) $_GET['plan']) : '';
$pre_plan  = isset($plans[$requested]) ? $requested : 'monthly';

/* No-JS fallback states, set by actions/submit-booking.php redirects. */
$flash_status = $_GET['booking'] ?? '';
$flash_msg    = $_GET['msg'] ?? '';
$show_confirm = ($flash_status === 'success');
$confirm = [
    'name'   => $_GET['name']   ?? '',
    'ref'    => $_GET['ref']    ?? '',
    'plan'   => $_GET['plan_label'] ?? '',
    'when'   => $_GET['when']   ?? '',
    'slot'   => $_GET['slot']   ?? '',
    'price'  => $_GET['price']  ?? '',
];
?>

<!-- Booking hero -->
<section class="bk-hero" aria-labelledby="bk-title">
    <div class="wrap">
        <p class="kicker" data-reveal><span class="rule"></span>Booking</p>
        <h1 class="bk-hero__title" id="bk-title" data-reveal>Book your <em>session</em></h1>
        <p class="bk-hero__sub" data-reveal>
            Pick a plan, choose when, and we'll be ready for you. Your first session
            includes a walk-through with a trainer. Pay at the gym — cash or M-Pesa.
        </p>
    </div>
</section>

<!-- Booking form -->
<section class="bk-main" aria-label="Booking form">
    <div class="wrap bk-grid">

        <div id="booking-formwrap" <?= $show_confirm ? 'hidden' : '' ?>>
            <?php if ($flash_status === 'error'): ?>
            <p class="form-banner form-banner--err" role="alert" style="margin-bottom:1.5rem">
                <?= e($flash_msg !== '' ? $flash_msg : 'Something went wrong — please try again, or WhatsApp us.') ?>
            </p>
            <?php endif; ?>

            <form class="bk-form" id="booking-form" action="actions/submit-booking.php" method="post" novalidate>
                <?= csrf_field() ?>
                <?= honeypot_field() ?>
                <input type="hidden" name="ajax" value="0">

                <!-- 1 · Plan -->
                <fieldset class="bk-fieldset" style="border:0;padding:0;margin:0">
                    <legend class="bk-legend">1 · Choose your plan</legend>
                    <div class="plan-rows">
                        <?php foreach ($plans as $key => $p): ?>
                        <label class="plan-row">
                            <input type="radio" name="plan" value="<?= e($key) ?>" <?= $key === $pre_plan ? 'checked' : '' ?>
                                   data-plan-label="<?= e($p['label']) ?>" data-plan-price="<?= e(money($p['price'])) ?>">
                            <span class="plan-row__name"><?= e($p['label']) ?><?php if (!empty($p['best'])): ?><span class="plan-row__best">Best value</span><?php endif; ?></span>
                            <span class="plan-row__price"><?= e(money($p['price'])) ?></span>
                            <span class="plan-row__tag"><?= e($p['tagline']) ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="form__error" data-error-for="plan" style="margin-top:.6rem"></p>
                </fieldset>

                <!-- 2 · When -->
                <fieldset style="border:0;padding:0;margin:0">
                    <legend class="bk-legend">2 · When do you want to start?</legend>
                    <div class="form form--cream" style="gap:1.2rem">
                        <div class="form__row">
                            <div class="form__field">
                                <label for="bk-date">Preferred start date</label>
                                <input type="date" id="bk-date" name="date" required>
                                <p class="form__error" data-error-for="date"></p>
                            </div>
                            <div class="form__field">
                                <label for="bk-slot">Time slot</label>
                                <select id="bk-slot" name="slot" required>
                                    <option value="">Choose a slot…</option>
                                    <?php foreach (rg('slots') as $s): ?>
                                    <option value="<?= e($s) ?>"><?= e($s) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p class="form__error" data-error-for="slot"></p>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- 3 · About you -->
                <fieldset style="border:0;padding:0;margin:0">
                    <legend class="bk-legend">3 · About you</legend>
                    <div class="form form--cream" style="gap:1.2rem">
                        <div class="form__row">
                            <div class="form__field">
                                <label for="bk-name">Full name</label>
                                <input type="text" id="bk-name" name="name" autocomplete="name" required>
                                <p class="form__error" data-error-for="name"></p>
                            </div>
                            <div class="form__field">
                                <label for="bk-phone">Phone (M-Pesa number)</label>
                                <input type="tel" id="bk-phone" name="phone" inputmode="tel" autocomplete="tel" placeholder="0712 345 678" required>
                                <p class="form__error" data-error-for="phone"></p>
                            </div>
                        </div>
                        <div class="form__field">
                            <label for="bk-email">Email <small style="text-transform:none;font-weight:400">(optional — for your plan)</small></label>
                            <input type="email" id="bk-email" name="email" autocomplete="email" placeholder="you@example.com">
                            <p class="form__error" data-error-for="email"></p>
                        </div>
                        <div class="form__field">
                            <label for="bk-goal">Main goal</label>
                            <select id="bk-goal" name="goal">
                                <?php foreach (rg('goals') as $g): ?>
                                <option value="<?= e($g) ?>" <?= $g === 'General fitness' ? 'selected' : '' ?>><?= e($g) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form__field">
                            <span class="form__label">Experience level</span>
                            <div class="seg" role="radiogroup" aria-label="Experience level">
                                <?php foreach (rg('levels') as $i => $lv): ?>
                                <label><input type="radio" name="level" value="<?= e($lv) ?>" <?= $i === 0 ? 'checked' : '' ?>><?= e($lv) ?></label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <label class="check">
                            <input type="checkbox" name="wants_trainer" value="1">
                            <span class="check__box" aria-hidden="true"><svg viewBox="0 0 14 14" fill="none"><path d="M2 7.5 5.5 11 12 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <span>I'd like a trainer<small>Recommended for first-timers — a coach is assigned to you on day one.</small></span>
                        </label>
                    </div>
                </fieldset>

                <!-- 4 · Payment -->
                <fieldset style="border:0;padding:0;margin:0">
                    <legend class="bk-legend">4 · Payment</legend>
                    <div class="pay-note">
                        <p><?= e(rg('mpesa')['note']) ?> M-Pesa till: <strong><?= e(rg('mpesa')['till']) ?></strong>. Pay on arrival — we'll confirm your booking by phone or SMS.</p>
                        <p>No deposit needed to book. No joining fee, no contract.</p>
                    </div>
                </fieldset>

                <div>
                    <button class="btn btn--primary" type="submit">Confirm booking</button>
                    <p class="form-status" id="booking-status" role="status" aria-live="polite" style="margin-top:1rem"></p>
                </div>
            </form>
        </div>

        <!-- Live summary (updates as you type; sticky on desktop) -->
        <aside class="bk-summary-wrap" aria-label="Booking summary">
            <div class="bk-summary">
                <h2>Your booking</h2>
                <dl>
                    <div class="srow"><dt>Plan</dt><dd id="sum-plan">—</dd></div>
                    <div class="srow"><dt>Start date</dt><dd id="sum-when">—</dd></div>
                    <div class="srow"><dt>Time slot</dt><dd id="sum-slot">—</dd></div>
                </dl>
                <div class="stotal"><dt>Total</dt><dd id="sum-total"><?= e(money($plans[$pre_plan]['price'])) ?></dd></div>
                <p class="spay">Pay at the desk or via M-Pesa (till <?= e(rg('mpesa')['till']) ?>). Weekly saves you <?= e(money($savings['weekly_save'])) ?> vs. daily; monthly works out to about <?= e(money($savings['monthly_per_day'])) ?> a day.</p>
            </div>
        </aside>
    </div>
</section>

<!-- Confirmation (shown after successful submit — AJAX or no-JS redirect) -->
<section class="bk-main" id="booking-confirm" aria-labelledby="cf-heading" tabindex="-1" <?= $show_confirm ? '' : 'hidden' ?>>
    <div class="wrap">
        <div class="bk-confirm">
            <p class="bk-confirm__tag">Booking received</p>
            <h2 id="cf-heading">You're booked in,<br><em>see you soon.</em></h2>
            <p>Thank you, <strong id="cf-name"><?= e($confirm['name']) ?></strong>. We'll call or text <?= e(rg('phone_display')) ?>-verified numbers to confirm your slot. Karibu Rock Gym.</p>
            <div class="bk-confirm__details">
                <div class="srow"><dt>Booking reference</dt><dd id="cf-ref"><?= e($confirm['ref']) ?></dd></div>
                <div class="srow"><dt>Plan</dt><dd id="cf-plan"><?= e($confirm['plan']) ?></dd></div>
                <div class="srow"><dt>Start date</dt><dd id="cf-when"><?= e($confirm['when']) ?></dd></div>
                <div class="srow"><dt>Time slot</dt><dd id="cf-slot"><?= e($confirm['slot']) ?></dd></div>
                <div class="srow"><dt>Amount due on arrival</dt><dd id="cf-price"><?= e($confirm['price']) ?></dd></div>
            </div>
            <div class="bk-confirm__actions">
                <a class="btn btn--primary" href="index.php">Back to home</a>
                <a class="btn btn--outline" href="https://wa.me/<?= e(rg('whatsapp_number')) ?>" target="_blank" rel="noopener">Message us on WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

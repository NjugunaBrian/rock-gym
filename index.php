<?php
/**
 * ROCK GYM — Home page (sections B–K).
 * Copy follows one rule: warm, direct, plain English. Beginners first.
 */
$page_id = 'home';
require_once __DIR__ . '/includes/header.php';

$plans     = rg('plans');
$savings   = plan_savings_lines();
$metrics   = rg('metrics');
$trainers  = rg('trainers');
$testis    = rg('testimonials');
$faqs      = rg('faqs');
$socials   = rg('socials');

/* FAQ answers (order matches the questions in includes/config.php).
   Anything that can change (hours, prices, till) is pulled from config. */
$hours_lines = [];
foreach (rg('hours') as $h) { $hours_lines[] = $h['days'] . ': ' . $h['time']; }
$faq_answers = [
    "Yes — and that's most of our work. Trainers are on the floor from beginner training to advanced training, so your coach writes your first plan, walks you through every machine and stays with you on the floor. You won't be left to guess.",
    "Yes. " . money($plans['daily']['price']) . " at the desk gets you the whole day — all equipment and floor support included. No membership, no paperwork. Pay cash or M-Pesa.",
    "Comfortable clothes you can move in, clean indoor trainers and a bottle of water. That's it. We have changing rooms and lockers; bring your own towel if you like.",
    "The honest way: a plan you can repeat. Your trainer combines strength work, cardio and simple food changes you can actually afford and follow — no detox teas, no shortcuts. Most members see real change in 8–12 weeks of showing up 3–4 times a week.",
    "Yes. Monthly members can freeze for up to a month — travelling, sick, or tight before payday, we get it. Tell the desk before your month ends and the days carry over.",
    implode(' ', $hours_lines) . " Trainers are on the floor through opening hours.",
    "We're in " . rg('location') . " — " . rg('address') . ". The map below has the pin: tap “Get directions” and your phone will take you there. Look for the orange ROCK GYM sign.",
    "Yes — cash and M-Pesa both work, for daily, weekly and monthly. The till is " . rg('mpesa')['till'] . " (shown at the desk and on the booking page). You pay when you come in; booking online just reserves your slot.",
    "Perfect — you're exactly who this gym is for. Half our members started as complete beginners. Your first session is a walk-through: we see where you are and your plan starts there. Nobody is rushing you.",
    "Yes — women train with us at every hour, from first-timers to competitors. Female trainers are on rotation every day and the floor is supervised at all times.",
];

/* No-JS fallback status banners (set by actions/submit-contact.php). */
$contact_status = $_GET['contact'] ?? '';
$contact_msg    = $_GET['msg'] ?? '';
?>

<!-- ═══════════════════ B. HERO ═══════════════════ -->
<section class="hero grain-dark" aria-label="Welcome to Rock Gym">
    <div class="hero__media" aria-hidden="true">
        <!-- Hero photo: Black men lifting in a busy gym. Blurred + brown overlay for readability. -->
        <img src="assets/img/hero.jpg" alt="" fetchpriority="high" decoding="async">
    </div>
    <div class="hero__content wrap">
        <p class="hero__kicker" data-hero="1"><span class="rule"></span>Rock Gym · Nyeri Town · Kenya</p>
        <h1 class="hero__title">
            <span class="hero__line"><span data-hero="2">Get stronger.</span></span>
            <span class="hero__line"><span data-hero="3">Lose weight.</span></span>
            <span class="hero__line"><span data-hero="4"><em>Start where you are.</em></span></span>
        </h1>
        <p class="hero__sub" data-hero="5">
            New to the gym? Our trainers coach you from your very first session
            to advanced training. Right here in Nyeri.
        </p>
        <div class="hero__ctas" data-hero="6">
            <a class="btn btn--primary" href="booking.php">Book a session</a>
            <a class="btn btn--ghost" href="#pricing">See pricing</a>
        </div>
    </div>
    <div class="hero__meta wrap" data-hero="7">
        <span>Beginners are welcome</span>
        <span>Trainers on the floor from first session to advanced</span>
        <span>Open today: <?= e(hours_today()) ?></span>
    </div>
</section>

<!-- ═══════════════════ C. METRICS STRIP ═══════════════════ -->
<section class="metrics" aria-label="Rock Gym in numbers">
    <div class="wrap metrics__grid">
        <?php foreach ($metrics as $m): ?>
        <div class="stat" data-reveal>
            <span class="stat__num" data-count="<?= e((string) $m['value']) ?>" data-suffix="<?= e($m['suffix']) ?>"><?= e(number_format((float) $m['value']) . $m['suffix']) ?></span>
            <span class="stat__label"><?= e($m['label']) ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ═══════════════════ D. ABOUT ═══════════════════ -->
<section class="about grain section" id="about">
    <div class="wrap">
        <header class="section__head" data-reveal>
            <p class="kicker"><span class="rule"></span>01 · The gym</p>
            <h2 class="section__title">A serious gym that <em>won't intimidate you.</em></h2>
        </header>
        <div class="about__grid">
            <figure class="about__photo" data-reveal>
                <img src="assets/img/about.jpg" alt="A Rock Gym member smiling on the gym floor, resting on a rack between sets" loading="lazy" decoding="async" width="1100" height="1375">
                <figcaption>The floor at Rock Gym, Nyeri — where everyone trains.</figcaption>
            </figure>
            <div class="about__points">
                <p class="about__lead" data-reveal>Rock Gym is for anyone in Nyeri who wants to get stronger, lose weight and feel confident in their own skin — from people who have never touched a barbell to athletes chasing a season.</p>
                <ol class="points">
                    <li class="point" data-reveal>
                        <span class="point__num">01</span>
                        <div><h3>Trainers for every level</h3><p>From your first squat to advanced programming — someone is always on the floor who knows your name and your goal.</p></div>
                    </li>
                    <li class="point" data-reveal>
                        <span class="point__num">02</span>
                        <div><h3>Zero judgement</h3><p>Everybody here started somewhere. The music is loud, the egos are small, and the person racking weights next to you remembers their own first week.</p></div>
                    </li>
                    <li class="point" data-reveal>
                        <span class="point__num">03</span>
                        <div><h3>Real goals, real plans</h3><p>Strength, weight loss, fitness, confidence. Tell your trainer the goal; they build the plan around it and check in on it every month.</p></div>
                    </li>
                    <li class="point" data-reveal>
                        <span class="point__num">04</span>
                        <div><h3>Pay the way that fits</h3><p>Daily, weekly or monthly — cash or M-Pesa. Train when life allows; pay for what you use. No contracts.</p></div>
                    </li>
                </ol>
            </div>
        </div>
        <blockquote class="pullquote" data-reveal>
            <p>“You don't have to be fit to walk in. <em>Walking in is how you get fit.</em>”</p>
            <cite>House rule №1 — painted above the door</cite>
        </blockquote>
    </div>
</section>

<!-- ═══════════════════ E. TRAIN WITH A COACH ═══════════════════ -->
<section class="coach" aria-labelledby="coach-title">
    <div class="wrap">
        <p class="kicker kicker--onDark" data-reveal><span class="rule"></span>First time?</p>
        <h2 class="coach__title" id="coach-title" data-reveal>
            Never been to a gym? <em>Perfect.</em><br>You won't train alone.
        </h2>
        <ol class="coach__steps">
            <li class="coach__step" data-reveal>
                <span class="coach__num">1</span>
                <h3>Meet your trainer</h3>
                <p>On day one we pair you with a coach and walk you through the floor — no figuring it out alone.</p>
            </li>
            <li class="coach__arrow" aria-hidden="true" data-reveal>→</li>
            <li class="coach__step" data-reveal>
                <span class="coach__num">2</span>
                <h3>Get your plan</h3>
                <p>A simple plan for your body, your goal and your level. Written down, not guesswork.</p>
            </li>
            <li class="coach__arrow" aria-hidden="true" data-reveal>→</li>
            <li class="coach__step" data-reveal>
                <span class="coach__num">3</span>
                <h3>Train with support</h3>
                <p>Your trainer coaches you on the floor, every session — from beginner training to advanced.</p>
            </li>
        </ol>
        <div class="coach__cta" data-reveal>
            <a class="btn btn--primary" href="booking.php">Book your first session</a>
            <p class="coach__note">Beginners are welcome. Trainers are on the floor from beginner training to advanced training.</p>
        </div>
    </div>
</section>

<!-- ═══════════════════ F. TRAINERS ═══════════════════ -->
<section class="trainers grain section" id="trainers">
    <div class="trainers__bg" aria-hidden="true"></div>
    <div class="wrap trainers__inner">
        <header class="section__head" data-reveal>
            <p class="kicker"><span class="rule"></span>02 · The coaches</p>
            <h2 class="section__title">The people <em>on the floor</em></h2>
            <p class="section__lead">Certified trainers who coach beginners and push advanced athletes — often in the same hour.</p>
        </header>
        <ul class="trainers__grid">
            <?php foreach ($trainers as $t): ?>
            <li class="trainer" data-reveal>
                <img class="trainer__photo" src="<?= e($t['photo']) ?>" alt="Portrait of <?= e($t['name']) ?>, <?= e($t['role']) ?> trainer at Rock Gym Nyeri" loading="lazy" decoding="async" width="800" height="1000">
                <div class="trainer__info">
                    <h3 class="trainer__name"><?= e($t['name']) ?></h3>
                    <p class="trainer__role"><?= e($t['role']) ?></p>
                    <p class="trainer__cert"><?= e($t['cert']) ?></p>
                    <p class="trainer__line"><?= e($t['line']) ?></p>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ═══════════════════ G. PRICING ═══════════════════ -->
<section class="pricing grain section" id="pricing">
    <div class="wrap">
        <header class="section__head" data-reveal>
            <p class="kicker"><span class="rule"></span>03 · The rate card</p>
            <h2 class="section__title">Simple prices. <em>No contracts.</em></h2>
            <p class="section__lead">Walk in and pay at the desk, or book online and pay when you come. Cash or M-Pesa.</p>
        </header>

        <div class="ledger" data-reveal>
            <div class="ledger__head" aria-hidden="true">
                <span>Plan</span><span>What's included</span><span class="ledger__head-rate">Rate</span><span></span>
            </div>
            <?php foreach ($plans as $key => $p): ?>
            <article class="ledger__row<?= !empty($p['best']) ? ' ledger__row--best' : '' ?>">
                <div class="ledger__plan">
                    <h3 class="ledger__name"><?= e($p['label']) ?></h3>
                    <p class="ledger__tagline"><?= e($p['tagline']) ?></p>
                    <?php if (!empty($p['best'])): ?><span class="stamp">Best value</span><?php endif; ?>
                </div>
                <ul class="ledger__includes">
                    <?php foreach ($p['includes'] as $inc): ?><li><?= e($inc) ?></li><?php endforeach; ?>
                </ul>
                <p class="ledger__price"><span class="ledger__amount"><?= e(money($p['price'])) ?></span></p>
                <div class="ledger__cta">
                    <a class="btn btn--outline btn--sm" href="booking.php?plan=<?= e($key) ?>">Book <?= e(strtolower($p['label'])) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <ul class="pricing__notes" data-reveal>
            <li>Weekly works out cheaper than paying daily: seven days at the daily rate would be <?= e(money($savings['weekly_full'])) ?> — the weekly plan saves you <?= e(money($savings['weekly_save'])) ?>.</li>
            <li>Monthly works out to about <strong><?= e(money($savings['monthly_per_day'])) ?> a day</strong> — the best value if you train twice a week or more.</li>
            <li><?= e(rg('mpesa')['note']) ?> M-Pesa till: <strong><?= e(rg('mpesa')['till']) ?></strong>.</li>
        </ul>
    </div>
</section>

<!-- ═══════════════════ H. TESTIMONIALS ═══════════════════ -->
<section class="testis grain section" aria-labelledby="testis-title">
    <div class="wrap">
        <header class="section__head" data-reveal>
            <p class="kicker"><span class="rule"></span>04 · Members</p>
            <h2 class="section__title" id="testis-title">People from Nyeri, <em>in their own words</em></h2>
        </header>
        <div class="testis__grid">
            <?php foreach ($testis as $i => $t): ?>
            <figure class="testi" data-reveal>
                <span class="testi__mark" aria-hidden="true">“</span>
                <blockquote><p><?= e($t['quote']) ?></p></blockquote>
                <figcaption>
                    <span class="testi__name"><?= e($t['name']) ?></span>
                    <span class="testi__result"><?= e($t['result']) ?></span>
                </figcaption>
            </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════ I. FAQ ═══════════════════ -->
<section class="faq grain section" id="faq">
    <div class="wrap faq__grid">
        <div class="faq__left" data-reveal>
            <p class="kicker"><span class="rule"></span>05 · Questions</p>
            <h2 class="section__title">Frequently asked <em>questions</em></h2>
            <p class="section__lead">Everything first-timers ask us — straight answers, no sales talk.</p>
            <div class="faq__aside">
                <p>Still unsure about something?</p>
                <a class="btn btn--outline btn--sm" href="https://wa.me/<?= e(rg('whatsapp_number')) ?>?text=<?= rawurlencode(rg('whatsapp_message')) ?>" target="_blank" rel="noopener">WhatsApp us</a>
            </div>
        </div>
        <div class="faq__right">
            <?php foreach ($faqs as $i => $q): $n = $i + 1; ?>
            <div class="acc__item" data-reveal>
                <h3 class="acc__heading">
                    <button class="acc__btn" type="button" id="faq-b<?= $n ?>" aria-expanded="false" aria-controls="faq-p<?= $n ?>">
                        <span class="acc__q"><?= e($q) ?></span>
                        <span class="acc__icon" aria-hidden="true"></span>
                    </button>
                </h3>
                <div class="acc__panel" id="faq-p<?= $n ?>" role="region" aria-labelledby="faq-b<?= $n ?>">
                    <div class="acc__inner"><p><?= e($faq_answers[$i]) ?></p></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════ J. MAP ═══════════════════ -->
<section class="map grain section" id="map" aria-labelledby="map-title">
    <div class="wrap">
        <header class="section__head" data-reveal>
            <p class="kicker"><span class="rule"></span>06 · Find us</p>
            <h2 class="section__title" id="map-title">Find us in <em>Nyeri town</em></h2>
        </header>
        <div class="map__grid">
            <div class="map__info" data-reveal>
                <!-- ✏️ Replace the iframe URL in includes/config.php (map_embed) with your exact Google Maps pin. -->
                <h3>Address</h3>
                <p><?= e(rg('address')) ?></p>
                <h3>Opening hours</h3>
                <ul class="map__hours">
                    <?php foreach (rg('hours') as $h): ?>
                    <li><span><?= e($h['days']) ?></span><span><?= e($h['time']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <a class="btn btn--outline btn--sm" href="<?= e(rg('map_directions')) ?>" target="_blank" rel="noopener">Get directions</a>
            </div>
            <div class="map__frame" data-reveal>
                <iframe src="<?= e(rg('map_embed')) ?>" loading="lazy" allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade" title="Map showing Rock Gym in Nyeri Town, Kenya"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ K. CONTACT ═══════════════════ -->
<section class="contact grain-dark section" id="contact" aria-labelledby="contact-title">
    <div class="wrap">
        <header class="section__head" data-reveal>
            <p class="kicker kicker--onDark"><span class="rule"></span>07 · Talk to us</p>
            <h2 class="section__title" id="contact-title">Come see us. <em>Or start here.</em></h2>
        </header>

        <div class="contact__grid">
            <div class="contact__info" data-reveal>
                <a class="contact__phone" href="tel:<?= e(rg('phone_intl')) ?>"><?= e(rg('phone_display')) ?></a>
                <p class="contact__hint">Call or WhatsApp — we answer during opening hours.</p>
                <ul class="contact__list">
                    <li><span>Email</span><a class="u-link" href="mailto:<?= e(rg('email')) ?>"><?= e(rg('email')) ?></a></li>
                    <li><span>Address</span><p><?= e(rg('address')) ?></p></li>
                    <li><span>Hours</span><p><?= e(rg('hours')[0]['days']) ?> <?= e(rg('hours')[0]['time']) ?> · <?= e(rg('hours')[2]['days']) ?> <?= e(rg('hours')[2]['time']) ?></p></li>
                </ul>
                <ul class="socials" aria-label="Rock Gym on social media">
                    <?php
                    $icons = [
                        'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2m0 1.8c-3.1 0-3.5 0-4.8.1-1.1.1-1.5.2-1.9.3-.5.2-.8.4-1.1.7-.3.3-.6.7-.7 1.1-.1.4-.3.8-.3 1.9-.1 1.3-.1 1.6-.1 4.8s0 3.5.1 4.8c.1 1.1.2 1.5.3 1.9.2.5.4.8.7 1.1.3.3.7.6 1.1.7.4.1.8.3 1.9.3 1.3.1 1.6.1 4.8.1s3.5 0 4.8-.1c1.1-.1 1.5-.2 1.9-.3.5-.2.8-.4 1.1-.7.3-.3.6-.7.7-1.1.1-.4.3-.8.3-1.9.1-1.3.1-1.6.1-4.8s0-3.5-.1-4.8c-.1-1.1-.2-1.5-.3-1.9-.2-.5-.4-.8-.7-1.1-.3-.3-.7-.6-1.1-.7-.4-.1-.8-.3-1.9-.3-1.3-.1-1.6-.1-4.8-.1m0 3.1a4.9 4.9 0 1 1 0 9.8 4.9 4.9 0 0 1 0-9.8m0 1.8a3.1 3.1 0 1 0 0 6.2 3.1 3.1 0 0 0 0-6.2m5.2-2.1a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4"/>',
                        'facebook'  => '<path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12"/>',
                        'tiktok'    => '<path d="M19.6 5.8a4.9 4.9 0 0 1-3.5-1.6A4.9 4.9 0 0 1 15 1h-3.4v13.4a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V8.2a6.3 6.3 0 1 0 5.4 6.2V8.7a8.2 8.2 0 0 0 4.6 1.4V6.7c0-.3 0-.6-.1-.9z"/>',
                        'x'         => '<path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3l-4.9-6.4L6.4 22H3.3l7.3-8.3L2.8 2h6.4l4.4 5.9L18.9 2zm-1.1 18.1h1.7L7.4 3.8H5.6l12.2 16.3z"/>',
                        'youtube'   => '<path d="M23 12s0-3.3-.4-4.8c-.2-.9-.9-1.6-1.8-1.8C19.2 5 12 5 12 5s-7.2 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 8.7 1 12 1 12s0 3.3.4 4.8c.2.9.9 1.6 1.8 1.8 1.6.4 8.8.4 8.8.4s7.2 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.5.4-4.8.4-4.8zM9.8 15.3V8.7l5.9 3.3-5.9 3.3z"/>',
                    ];
                    foreach ($socials as $net => $s): ?>
                    <li>
                        <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener" aria-label="<?= e(rg('name')) ?> on <?= e(ucfirst($net)) ?> (<?= e($s['handle']) ?>)">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false"><?= $icons[$net] ?? '' ?></svg>
                            <span class="socials__handle"><?= e($s['handle']) ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="contact__formwrap" data-reveal>
                <?php if ($contact_status === 'success'): ?>
                <p class="form-banner form-banner--ok" role="status">Thank you — your message is with us. We'll call or text you back the same day.</p>
                <?php elseif ($contact_status === 'error'): ?>
                <p class="form-banner form-banner--err" role="alert"><?= e($contact_msg !== '' ? $contact_msg : 'Something went wrong — please try again, or WhatsApp us.') ?></p>
                <?php endif; ?>

                <form class="form" id="contact-form" action="actions/submit-contact.php" method="post" novalidate>
                    <?= csrf_field() ?>
                    <?= honeypot_field() ?>
                    <input type="hidden" name="ajax" value="0">
                    <div class="form__row">
                        <div class="form__field">
                            <label for="c-name">Your name</label>
                            <input type="text" id="c-name" name="name" autocomplete="name" required>
                            <p class="form__error" data-error-for="name"></p>
                        </div>
                        <div class="form__field">
                            <label for="c-phone">Phone</label>
                            <input type="tel" id="c-phone" name="phone" inputmode="tel" autocomplete="tel" placeholder="07XX XXX XXX" required>
                            <p class="form__error" data-error-for="phone"></p>
                        </div>
                    </div>
                    <div class="form__field">
                        <label for="c-goal">Your main goal</label>
                        <select id="c-goal" name="goal">
                            <option value="General fitness">General fitness</option>
                            <?php foreach (rg('goals') as $g): if ($g === 'General fitness') continue; ?>
                            <option value="<?= e($g) ?>"><?= e($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form__field">
                        <label for="c-message">Your message</label>
                        <textarea id="c-message" name="message" rows="4" required placeholder="Ask us anything — or tell us when you'd like to start."></textarea>
                        <p class="form__error" data-error-for="message"></p>
                    </div>
                    <button class="btn btn--primary" type="submit">Send message</button>
                    <p class="form-status" id="contact-status" role="status" aria-live="polite"></p>
                </form>
            </div>
        </div>

        <p class="contact__closing" data-reveal><em>See you on the floor.</em></p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

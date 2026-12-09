<?php
/**
 * ─────────────────────────────────────────────────────────────────────────────
 *  ROCK GYM — NYERI  ·  SITE CONFIGURATION
 * ─────────────────────────────────────────────────────────────────────────────
 *  Everything the gym owner may want to change lives in THIS file.
 *  Lines / blocks marked with  ✏️  are placeholders — replace before go-live.
 *  See README.md for the full "replace before launch" checklist.
 */

declare(strict_types=1);

// Sessions are used for CSRF tokens, rate limiting and admin login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Africa/Nairobi'); // Kenyan time

$rock_gym = [

    /* ── Identity ─────────────────────────────────────────────────────────── */
    'name'          => 'Rock Gym',
    'location'      => 'Nyeri Town, Nyeri County, Kenya',
    'address'       => 'Rock Gym, Nyeri Town, Nyeri County, Kenya', // ✏️ PLACEHOLDER — paste your exact street address / estate
    'est_year'      => 2020,          // ✏️ year you opened the doors

    /* ── Contact ──────────────────────────────────────────────────────────── */
    'phone_display'  => '0710 268 389',                    // how the number is shown
    'phone_intl'     => '+254710268389',                   // tel: / WhatsApp format
    'whatsapp_number'=> '254710268389',                   // digits only, country code first
    'whatsapp_message'=> "Hi Rock Gym, I'd like to know more about membership.",
    'email'          => 'hello@rockgymnyeri.co.ke',        // ✏️ PLACEHOLDER — your real email
    'notify_email'   => 'hello@rockgymnyeri.co.ke',        // ✏️ where booking/contact alerts are sent
    'email_from'     => 'website@rockgymnyeri.co.ke',      // ✏️ must be an address on YOUR domain (else mail() may fail)

    /* ── Opening hours (display + "open today" line are built from this) ──── */
    'hours' => [
        ['days' => 'Monday – Friday',            'time' => '5:30 am – 9:00 pm', 'wd' => [1, 2, 3, 4, 5]],
        ['days' => 'Saturday',                   'time' => '6:00 am – 6:00 pm', 'wd' => [6]],
        ['days' => 'Sunday & public holidays',   'time' => '8:00 am – 1:00 pm', 'wd' => [0]],
    ],

    /* ── Booking time slots (shown on booking.php) ────────────────────────── */
    'slots' => [
        'Early morning (5:30 – 8:00 am)',
        'Morning (8:00 am – 12:00 pm)',
        'Afternoon (12:00 – 4:00 pm)',
        'Evening (4:00 – 9:00 pm)',
    ],

    /* ── Metrics strip on the home page (count-up numbers) ✏️ ─────────────── */
    'metrics' => [
        ['value' => 6,    'suffix' => '',  'label' => 'Years in business'],
        ['value' => 1200, 'suffix' => '+', 'label' => 'People trained'],
        ['value' => 8,    'suffix' => '',  'label' => 'Certified trainers'],
    ],

    /* ── Pricing (KES) ✏️ — the weekly/monthly savings are computed in code  */
    'currency' => 'KES',
    'plans' => [
        'daily' => [
            'label'   => 'Daily',
            'price'   => 150,
            'tagline' => 'One full day, pay at the door.',
            'includes'=> ['All equipment & weights', 'Trainer on the floor', 'Changing rooms & lockers'],
        ],
        'weekly' => [
            'label'   => 'Weekly',
            'price'   => 1000,
            'tagline' => 'Seven consecutive days.',
            'includes'=> ['Everything in Daily', 'Starter plan from a trainer', 'Save vs. paying daily'],
        ],
        'monthly' => [
            'label'    => 'Monthly',
            'price'    => 3000,
            'tagline'  => 'Unlimited access for the month.',
            'includes' => ['Everything in Weekly', 'Monthly goal check-in', 'Freeze anytime (see FAQ)'],
            'best'     => true,   // "Best value" stamp
        ],
    ],

    /* ── Booking / contact form choices ───────────────────────────────────── */
    'goals'  => ['General fitness', 'Strength', 'Weight loss', 'Confidence & consistency', 'Sports performance'],
    'levels' => ['Beginner', 'Intermediate', 'Advanced'],

    /* ── Trainers ✏️ — placeholder names, roles & certifications. Photos live
           in assets/img/ (trainer-1.jpg … trainer-4.jpg, 800×1000 recommended). */
    'trainers' => [
        [
            'name'  => 'Grace Wanjiru',
            'role'  => 'Head Coach · Beginner Foundations',
            'cert'  => 'ACE Certified Personal Trainer',
            'photo' => 'assets/img/trainer-1.jpg',
            'line'  => 'Has walked hundreds of first-timers through their very first session.',
        ],
        [
            'name'  => 'Peter Kamau',
            'role'  => 'Strength Training',
            'cert'  => 'ISSA Strength & Conditioning',
            'photo' => 'assets/img/trainer-2.jpg',
            'line'  => 'Runs the 6 a.m. strength crew and the powerlifting club.',
        ],
        [
            'name'  => 'Wangui Muthoni',
            'role'  => 'Weight Loss & Conditioning',
            'cert'  => 'NASM Certified Personal Trainer',
            'photo' => 'assets/img/trainer-3.jpg',
            'line'  => 'Circuits, cardio and honest nutrition talk — no detox teas.',
        ],
        [
            'name'  => 'Brian Otieno',
            'role'  => 'Advanced Conditioning',
            'cert'  => 'NSCA CSCS',
            'photo' => 'assets/img/trainer-4.jpg',
            'line'  => 'For athletes and regulars chasing performance — ropes, sprints, big lifts.',
        ],
    ],

    /* ── Testimonials ✏️ — placeholder names & results, Nyeri flavour ─────── */
    'testimonials' => [
        [
            'quote'  => "I hadn't exercised since high school and I was scared everyone would stare. Nobody did. Coach Grace wrote my plan on paper, we started with empty bars, and five months later I'm down 9 kg. Stairs up to Kamakwa don't complain anymore.",
            'name'   => 'Wanjiku, 34',
            'result' => 'Down 9 kg in 5 months',
        ],
        [
            'quote'  => "I sit at a desk on Kimathi Way all day and my back was complaining every evening. I came in to lose weight and stayed for the strength. First proper pull-up at 41 — the 6 a.m. crew clapped.",
            'name'   => 'Muthee, 41',
            'result' => 'First pull-up at 41',
        ],
        [
            'quote'  => "After my second baby I couldn't jog to catch a matatu. The trainers rebuilt me from slow treadmill walks to finishing my first 10K on the track at Ruring'u.",
            'name'   => 'Njeri, 27',
            'result' => 'First 10K after two kids',
        ],
        [
            'quote'  => "I used to train alone and wonder why nothing changed. Coach Brian fixed my squat and my diet in one week. Ten months on I'm up 8 kg of muscle — now I'm the one beginners ask for tips.",
            'name'   => 'Kevin, 22',
            'result' => '+8 kg muscle in 10 months',
        ],
    ],

    /* ── FAQs — rendered on the home page; edit freely ──────────────────────
           Answers that mention prices/hours pull from the settings above.  */
    'faqs' => [
        'Do you have trainers for beginners?',
        'Can I pay daily?',
        'What should I wear or bring?',
        'How do I lose weight?',
        'Can I freeze my membership?',
        'What are your opening hours?',
        'Where exactly are you in Nyeri?',
        'Can I pay by M-Pesa?',
        "I've never exercised. Will I keep up?",
        'Do women train at Rock Gym?',
    ],

    /* ── Social media ✏️ — placeholder handles ────────────────────────────── */
    'socials' => [
        'instagram' => ['handle' => '@rockgymnyeri', 'url' => 'https://instagram.com/rockgymnyeri'],
        'facebook'  => ['handle' => '@rockgymnyeri', 'url' => 'https://facebook.com/rockgymnyeri'],
        'tiktok'    => ['handle' => '@rockgymnyeri', 'url' => 'https://tiktok.com/@rockgymnyeri'],
        'x'         => ['handle' => '@rockgymnyeri', 'url' => 'https://x.com/rockgymnyeri'],
        'youtube'   => ['handle' => '@rockgymnyeri', 'url' => 'https://youtube.com/@rockgymnyeri'],
    ],

    /* ── M-Pesa ✏️ — PLACEHOLDER till / paybill. No live integration; payments
           are confirmed at the gym. A commented Daraja API hook sits in
           actions/submit-booking.php for future use. */
    'mpesa' => [
        'till'    => '123456',   // ✏️ PLACEHOLDER — your Buy Goods till
        'paybill' => '000000',   // ✏️ PLACEHOLDER — your Paybill (if any)
        'note'    => 'Pay at the desk (cash) or by M-Pesa using the till below.',
    ],

    /* ── Map ✏️ — replace q= with your exact pin when you have it ─────────── */
    'map_embed'      => 'https://maps.google.com/maps?q=Nyeri%20Town%2C%20Nyeri%20County%2C%20Kenya&z=14&output=embed',
    'map_directions' => 'https://www.google.com/maps/dir/?api=1&destination=Nyeri+Town,+Nyeri+County,+Kenya',

    /* ── Storage ──────────────────────────────────────────────────────────────
       'file'  → JSON files in data/ (works everywhere, zero setup)
       'mysql' → MySQL tables from schema.sql (cPanel database)               */
    'storage'  => 'file',
    'data_dir' => __DIR__ . '/../data',
    'mysql' => [
        'host'    => 'localhost',
        'db'      => 'rockgym',        // ✏️ cPanel: user_rockgym
        'user'    => 'rockgym_user',   // ✏️ cPanel: user_rockgym
        'pass'    => '',               // ✏️
        'charset' => 'utf8mb4',
    ],

    /* ── Admin panel (admin.php) ──────────────────────────────────────────────
       PASTE a password_hash() output below (generate with:
       php -r "echo password_hash('YOUR-NEW-PASSWORD', PASSWORD_DEFAULT);"
       While the hash is EMPTY, the plain fallback password is used —
       change it immediately after first login.                            */
    'admin_password_hash'     => '',            // paste hash here
    'admin_password_fallback' => 'rockgym2026', // ✏️ default password until you set a hash

    /* ── Anti-spam ───────────────────────────────────────────────────────── */
    'rate_limit'       => ['window' => 600, 'max' => 5],  // 5 submissions per 10 min
    'admin_rate_limit' => ['window' => 600, 'max' => 8],  // 8 login attempts per 10 min
];

/* Convenience shortcut used across templates: rg('phone_display') */
function rg(string $key) {
    global $rock_gym;
    return $rock_gym[$key] ?? null;
}

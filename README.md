# Rock Gym — Nyeri Town 🏋️🇰🇪

A complete, responsive website for **Rock Gym**, a gym in Nyeri town, Nyeri County, Kenya.
Built with **HTML, CSS, vanilla JavaScript and PHP 8+** — no frameworks, no build step.
Art-directed as an editorial "printed sports magazine meets strength journal": serif type,
oversized numerals, thin rules, asymmetric grid, paper-grain texture, and one rationed
accent colour (burnt orange) for CTAs and key numbers.

**Key message everywhere:** *Beginners are welcome. Trainers are on the floor from
beginner training to advanced training.*

---

## 1 · What's inside

```
rock-gym/
├── index.php            Home page (all sections A–K: hero → contact)
├── booking.php          Booking page (plan picker, live summary, confirmation)
├── admin.php            Password-protected dashboard: bookings & messages
├── schema.sql           MySQL tables (only needed for 'mysql' storage)
├── .htaccess            Apache: no directory listing, blocks data files, caching
├── README.md            This file
├── includes/
│   ├── config.php       ⭐ ALL editable settings: prices, phone, emails, socials,
│   │                    metrics, trainers, hours, M-Pesa details, admin password
│   ├── functions.php    CSRF, honeypot, rate limiting, validation, storage, email
│   ├── header.php       Shared <head>, nav, floating WhatsApp button
│   └── footer.php       Shared footer + script loading
├── actions/
│   ├── submit-booking.php   Booking POST handler (CSRF, honeypot, rate limit,
│   │                        validation, storage, mail(), Daraja hook comment)
│   └── submit-contact.php   Contact POST handler (same protections)
├── data/                JSON storage (protected by .htaccess) — bookings.json,
│   └── .htaccess        messages.json are created automatically on first save
└── assets/
    ├── css/style.css    Full design system (CSS variables, mobile-first)
    ├── js/main.js       Nav, mobile menu, reveals, count-ups, accordion, contact form
    ├── js/booking.js    Live summary, validation, AJAX booking + confirmation
    └── img/             Photos + favicon.svg (see §6 for the image list)
```

---

## 2 · Run it locally

You need PHP 8.0+ (`php -v` to check). From inside the `rock-gym` folder:

```bash
cd rock-gym
php -S localhost:8000
```

Open <http://localhost:8000>. Booking/contact submissions are stored in
`data/bookings.json` and `data/messages.json` (file storage — the default).
Admin dashboard: <http://localhost:8000/admin.php> — default password `rockgym2026`
(**change it** — see §5).

---

## 3 · Deploy on Kenyan shared hosting (cPanel)

1. **Upload** — zip the `rock-gym` folder, upload the zip in cPanel → *File Manager*
   into `public_html`, and extract there (so the site lives at the domain root).
   If it must live in a subfolder, that works too — all paths are relative.
2. **PHP version** — cPanel → *Select PHP Version* → PHP 8.0 or newer.
3. **Make `data/` writable** — in File Manager, set permissions on `rock-gym/data`
   to `755` (files inside `644`). PHP needs write access to save bookings/messages.
4. **(Optional) MySQL instead of JSON files**:
   - cPanel → *MySQL® Databases*: create a database (e.g. `user_rockgym`), a user,
     grant **ALL PRIVILEGES**, note the prefixed names cPanel adds.
   - cPanel → *phpMyAdmin* → select the database → *Import* → `schema.sql`.
   - In `includes/config.php`: set `'storage' => 'mysql'` and fill `mysql`
     host (usually `localhost`), db, user, pass.
5. **Email** — notifications use PHP `mail()`, which works on most cPanel hosts.
   If mail lands in spam or fails, see the PHPMailer/SMTP block in
   `includes/functions.php` → `notify_gym()` (uncomment and fill your SMTP details).
6. **HTTPS** — cPanel → *SSL/TLS Status* → *Run AutoSSL*, so the WhatsApp links,
   map and forms all run on `https://`.

### Nginx (VPS) equivalent of the .htaccess rules

```nginx
location ~* ^/(data|includes)/ { deny all; }
location ~* \.(json|log|sql|md|ini)$ { deny all; }
```

---

## 4 · The one file you edit: `includes/config.php`

| Setting | What it does |
| --- | --- |
| `address`, `map_embed`, `map_directions` | Address + Google Maps pin (embed iframe + "Get directions" link) |
| `phone_display`, `phone_intl`, `whatsapp_*` | Tap-to-call and the floating WhatsApp button + pre-filled message |
| `email`, `notify_email`, `email_from` | Contact email; where booking/message alerts go; sender address (must be on your domain) |
| `hours`, `slots` | Opening hours (drives the hero "Open today" line, FAQ, map) and booking time slots |
| `metrics` | The three count-up numbers on the home page |
| `plans` | Daily / Weekly / Monthly prices & inclusions. Savings lines are **computed** from these prices |
| `goals`, `levels` | Choices in the booking and contact forms |
| `trainers` | Name, role, certification, photo, one-liner for each trainer card |
| `testimonials` | Quotes shown on the home page (placeholder names — replace with real ones + consent) |
| `socials` | Instagram / Facebook / TikTok / X / YouTube URLs and handles |
| `mpesa` | Till & paybill shown at checkout. **No live M-Pesa integration** — a clearly marked Daraja API hook sits in `actions/submit-booking.php` |
| `storage` | `'file'` (default, JSON in `data/`) or `'mysql'` (PDO + schema.sql) |
| `admin_password_hash` / `admin_password_fallback` | Admin login — see §5 |
| `rate_limit`, `admin_rate_limit` | Anti-spam throttles (per browser session) |

---

## 5 · Admin dashboard

- URL: `https://your-domain/admin.php` (linked nowhere — keep it private).
- Default password: **`rockgym2026`**.
- **Set a real password hash** as soon as possible:

```bash
php -r "echo password_hash('MY-NEW-STRONG-PASSWORD', PASSWORD_DEFAULT);"
```

Paste the output into `admin_password_hash` in `includes/config.php`
(the plain fallback is then ignored). The dashboard lists bookings and messages,
marks phone numbers as tap-to-call links, and lets you delete records.
Sessions expire after 2 hours; failed logins are rate-limited.

---

## 6 · Replace before launch — the checklist

Everything marked ✏️ inside `includes/config.php`, plus:

**Images** (all live in `assets/img/`; current photos are realistic gym shots used as
professional placeholders — swap in your own gym & members when you have them):

| File | Used by | Recommended size | Notes |
| --- | --- | --- | --- |
| `hero.jpg` | Home hero background | **1920×1280** (3:2), ≤ 350 KB | Busy gym scene; gets blurred + brown overlay |
| `about.jpg` | About section photo | **1100×1375** (4:5 portrait) | One member or coach on the floor |
| `trainers-bg.jpg` | Trainers section fixed background | **1600×1200** (4:3) | Gym interior; shows through a 90 % cream veil |
| `trainer-1.jpg` … `trainer-4.jpg` | Trainer cards | **800×1000** (4:5 portrait) | One per coach, order matches `config.php` |
| `favicon.svg` | Browser tab icon | — | Editable text-based "R" mark |

**Text & details**

- [ ] Exact street address + Google Maps **pin** (`address`, `map_embed`, `map_directions` — search your gym on maps.google.com, press *Share → Embed a map*, copy the `src`, or keep the `output=embed` URL with your pin's `q=`).
- [ ] Real email (`email`, `notify_email`, `email_from`).
- [ ] Social handles (`socials`) — currently placeholder `@rockgymnyeri`.
- [ ] M-Pesa **till / paybill** (`mpesa`) — currently placeholders `123456` / `000000`.
- [ ] Trainer names, certifications and photos (`trainers`) — currently placeholders.
- [ ] Metrics (`metrics`) — years in business, people trained, certified trainers.
- [ ] Testimonial names & results — get consent before publishing real quotes.
- [ ] Admin password hash (§5).
- [ ] Booking "From" email (`email_from`) must exist on your hosting domain, or use the PHPMailer SMTP option.

---

## 7 · How the forms work (and how they're protected)

Both `actions/submit-booking.php` and `actions/submit-contact.php`:

1. **POST only** — anything else gets a 405 / redirect.
2. **CSRF token** — generated per session, verified with `hash_equals`, rotated on success.
3. **Honeypot** — a hidden `website` field; bots that fill it get a fake success and nothing is stored.
4. **Rate limiting** — max 5 submissions per 10 minutes per browser (session + IP fingerprint).
5. **Validation & sanitising** — every field is trimmed, tag-stripped and length-capped;
   Kenyan phone numbers are normalised to `07XXXXXXXX` / `01XXXXXXXX`; the plan/date/slot
   must match the config lists; dates can't be in the past.
6. **Storage** — JSON file with `flock` locking in `data/`, or MySQL via **PDO prepared
   statements** (schema in `schema.sql`). One switch in `config.php`.
7. **Email** — the gym gets a `mail()` notification for every booking/message
   (PHPMailer SMTP option documented in `functions.php`).
8. **Two response modes** — JSON for the fetch/AJAX path (styled success/error states,
   confirmation panel with booking reference), and a redirect fallback for no-JS browsers.

`index.php` and `booking.php` never echo user input without `htmlspecialchars`.

---

## 8 · Performance & accessibility notes

- Mobile-first; most CSS is a single file (~35 KB uncompressed) and the JS is ~9 KB total.
- Hero image is the only eager-loaded image (`fetchpriority="high"`); everything below
  the fold lazy-loads (`loading="lazy"`), including the map iframe.
- Images are compressed progressive JPEGs; the fixed trainers background falls back to a
  static one on iOS/Android (where `background-attachment: fixed` is unreliable).
- `prefers-reduced-motion` disables reveals, count-ups, the WhatsApp pulse and smooth scroll.
- Semantic HTML5, skip link, ARIA accordion (`aria-expanded`/`aria-controls`), live regions
  for form status, visible `:focus-visible` outlines, WCAG-checked colour pairs
  (small text always ≥ 4.5:1).

---

## 9 · Future upgrades

- **M-Pesa Daraja (STK push)** — integration hook documented step-by-step inside
  `actions/submit-booking.php`.
- **SMTP email** — ready-made block in `includes/functions.php` → `notify_gym()`.
- **JSON → MySQL** — flip one setting, run `schema.sql`.

<?php
/**
 * Shared page head + navigation (A. Navigation).
 * Pages set $page_id ('home' | 'booking') and $page_title before including.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

$page_id    = $page_id    ?? 'home';
$page_title = $page_title ?? 'Rock Gym — Nyeri Town · Get stronger, start where you are';
$prefix     = ($page_id === 'home') ? '' : 'index.php'; // anchor links work from both pages
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="Rock Gym Nyeri: a welcoming, serious gym in Nyeri town. Beginners are welcome — trainers on the floor from beginner to advanced training. Daily, weekly and monthly plans in KES.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..900;1,9..144,300..900&family=Source+Serif+4:ital,opsz,wght@0,8..60,300..700;1,8..60,300..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
<script>document.documentElement.classList.add('js');</script>
</head>
<body class="page-<?= e($page_id) ?>">
<a class="skip-link" href="#main">Skip to content</a>

<!-- L. Floating WhatsApp button (visible on every page) -->
<a class="wa-float" href="https://wa.me/<?= e(rg('whatsapp_number')) ?>?text=<?= rawurlencode(rg('whatsapp_message')) ?>"
   target="_blank" rel="noopener" aria-label="Chat with Rock Gym on WhatsApp">
    <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.5 14.4c-.3-.15-1.75-.86-2.02-.96-.27-.1-.47-.15-.66.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.08a8.1 8.1 0 0 1-2.38-1.47 8.9 8.9 0 0 1-1.65-2.06c-.17-.3-.02-.47.13-.62l.48-.55c.16-.18.2-.3.3-.5.1-.2.05-.38-.03-.53-.08-.15-.68-1.63-.93-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.03 1-1.03 2.45s1.06 2.85 1.2 3.05c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.75-.72 2-1.4.25-.7.25-1.28.17-1.4-.07-.13-.27-.2-.57-.35zM12.05 2a10 10 0 0 0-8.6 15.07L2 22l5.05-1.32A10 10 0 1 0 12.05 2z"/></svg>
</a>

<header class="site-nav" id="top">
    <div class="nav__bar wrap">
        <a class="nav__brand" href="<?= $page_id === 'home' ? '#top' : 'index.php' ?>">
            <span class="nav__brand-main">Rock&nbsp;Gym</span>
            <span class="nav__brand-sub">Nyeri&nbsp;·&nbsp;Est.&nbsp;<?= e((string) ((int) date('Y') - (int) (rg('metrics')[0]['value'] ?? 6))) ?></span>
        </a>
        <nav class="nav__links" id="nav-links" aria-label="Main navigation">
            <a class="u-link" href="<?= $prefix ?>#about">About</a>
            <a class="u-link" href="<?= $prefix ?>#trainers">Trainers</a>
            <a class="u-link" href="<?= $prefix ?>#pricing">Pricing</a>
            <a class="u-link" href="<?= $prefix ?>#faq">FAQ</a>
            <a class="u-link" href="<?= $prefix ?>#contact">Contact</a>
            <a class="btn btn--primary btn--sm nav__book" href="booking.php">Book</a>
        </nav>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Open menu">
            <span class="nav__toggle-line"></span>
            <span class="nav__toggle-line"></span>
        </button>
    </div>
</header>

<main id="main">

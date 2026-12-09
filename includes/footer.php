<?php
/** Shared footer + closing page shell. $extra_js (optional) is loaded after main.js. */
?>
</main>

<footer class="site-footer">
    <div class="wrap footer__grid">
        <div class="footer__brand">
            <a class="footer__wordmark" href="index.php">Rock&nbsp;Gym</a>
            <p class="footer__tag">A welcoming, serious gym in <?= e(rg('location')) ?>.</p>
        </div>
        <nav class="footer__nav" aria-label="Footer">
            <a class="u-link" href="<?= $page_id === 'home' ? '#about' : 'index.php#about' ?>">About</a>
            <a class="u-link" href="<?= $page_id === 'home' ? '#pricing' : 'index.php#pricing' ?>">Pricing</a>
            <a class="u-link" href="booking.php">Book a session</a>
            <a class="u-link" href="#contact">Contact</a>
        </nav>
        <div class="footer__meta">
            <p>© <?= e((string) date('Y')) ?> <?= e(rg('name')) ?>, <?= e(rg('location')) ?>.</p>
            <p class="footer__note">Prices in KES · Pay by cash or M-Pesa</p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js" defer></script>
<?php if (!empty($extra_js)): ?>
<script src="<?= e($extra_js) ?>" defer></script>
<?php endif; ?>
</body>
</html>

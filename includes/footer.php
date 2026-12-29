<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
?>
<footer class="site-footer">
    <div class="shell footer-inner">
        <div class="footer-brand"><span class="brand-mark footer-rune" aria-hidden="true">ᛉ</span><div><a class="footer-name" href="index.php">ARENA</a><span>Valhalla Security Labs</span></div></div>
        <div class="footer-info">
            <span>© <?= e(gmdate('Y')) ?> Valhalla Security Labs</span>
            <a href="contact.php">Contact</a>
            <a href="terms.php">Rules &amp; scope</a>
            <a href="privacy.php">Privacy</a>
            <a href="<?= e($config['organization_url']) ?>">VSL</a>
            <button type="button" data-open-preferences>Preferences</button>
        </div>
        <details class="rune-secret footer-secret"><summary aria-label="Inspect the raven rune" title="A peculiar rune">ᛟ</summary><p><span class="mono">EGG{RAVEN_SIGNAL_410}</span></p></details>
        <a class="back-top" href="#main-content" aria-label="Back to content">↑</a>
    </div>
</footer>
<?php require __DIR__ . '/cookies.php'; ?>
<script src="<?= e($config['bootstrap']['js']) ?>" integrity="<?= e($config['bootstrap']['js_integrity']) ?>" crossorigin="anonymous" defer></script>
<script src="assets/js/functions.js?v=0.3.0" defer></script>
</body>
</html>

<footer class="footer">
    <div class="footer-inner">
        <span>© <?= date('Y') ?> <?= e(site_setting('site_name', APP_NAME)) ?> — <?= e(site_setting('site_tagline', 'Track. Save. Share.')) ?></span>
    </div>
</footer>

<script>
    window.__MM__ = {
        url: <?= json_encode(APP_URL) ?>,
        csrf: <?= json_encode(Auth::csrfToken()) ?>,
        csrfField: <?= json_encode(CSRF_TOKEN_NAME) ?>,
        loggedIn: <?= Auth::check() ? 'true' : 'false' ?>
    };
</script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
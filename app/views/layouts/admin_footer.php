        </div>
    </main>
</div>
<script>
window.__MM__ = {
    url: <?= json_encode(APP_URL) ?>,
    csrf: <?= json_encode(Auth::csrfToken()) ?>,
    csrfField: <?= json_encode(CSRF_TOKEN_NAME) ?>,
    loggedIn: true
};
</script>
<script src="<?= asset('js/app.js') ?>"></script>
<script>
document.getElementById('adminMenuBtn')?.addEventListener('click', () => {
    document.getElementById('adminSidebar')?.classList.toggle('open');
});
</script>
</body>
</html>
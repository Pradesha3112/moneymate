<?php require VIEW_PATH . '/layouts/header.php'; ?>
<div class="error-page">
    <div class="error-card">
        <div class="error-code">404</div>
        <h1 class="error-title">Page not found</h1>
        <p class="error-sub">The page you're looking for doesn't exist or was moved.</p>
        <div class="error-actions">
            <a class="btn btn-primary" href="<?= url(Auth::check() ? '/dashboard' : '/login') ?>">Go to <?= Auth::check() ? 'Dashboard' : 'Login' ?></a>
        </div>
    </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
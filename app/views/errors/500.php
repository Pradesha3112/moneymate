<?php require VIEW_PATH . '/layouts/header.php'; ?>
<div class="error-page">
    <div class="error-card">
        <div class="error-code">500</div>
        <h1 class="error-title">Something went wrong</h1>
        <p class="error-sub">An unexpected error occurred. Please try again later.</p>
        <div class="error-actions">
            <a class="btn btn-primary" href="<?= url(Auth::check() ? '/dashboard' : '/login') ?>">Return home</a>
        </div>
    </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
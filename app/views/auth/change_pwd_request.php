<?php require VIEW_PATH . '/layouts/header.php'; ?>
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Change password</h1>
        <p class="auth-sub">We'll email a 6-digit code to <strong><?= e($user['email']) ?></strong>.</p>

        <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

        <form method="post" action="<?= url('/profile/password/send') ?>">
            <?= Auth::csrfField() ?>
            <button class="btn btn-primary btn-block" type="submit">Send code to email</button>
        </form>

        <p class="auth-foot"><a href="<?= url('/profile') ?>">← Back to profile</a></p>
    </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
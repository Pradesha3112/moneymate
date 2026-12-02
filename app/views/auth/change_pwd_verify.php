<?php require VIEW_PATH . '/layouts/header.php'; ?>
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Enter your code</h1>
        <p class="auth-sub">Check your email <strong><?= e($user['email']) ?></strong> for the 6-digit code.</p>

        <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

        <form method="post" action="<?= url('/profile/password/verify') ?>" novalidate>
            <?= Auth::csrfField() ?>

            <label class="field">
                <span>6-digit code</span>
                <input type="text" name="code" required inputmode="numeric" pattern="\d{6}" maxlength="6"
                       autocomplete="one-time-code" style="letter-spacing:6px;text-align:center;font-size:20px">
            </label>

            <label class="field">
                <span>New password</span>
                <input type="password" name="new_password" required minlength="8" autocomplete="new-password">
                <small class="hint">Min 8 chars, with upper, lower, digit & symbol.</small>
            </label>

            <label class="field">
                <span>Confirm new password</span>
                <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password">
            </label>

            <button class="btn btn-primary btn-block" type="submit">Update password</button>
        </form>

        <p class="auth-foot">
            <a href="<?= url('/profile/password') ?>">Resend code</a> ·
            <a href="<?= url('/profile') ?>">Cancel</a>
        </p>
    </div>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
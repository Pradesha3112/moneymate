<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">Common Settings</h1>
<p class="page-sub">Site identity + security tuning.</p>

<div class="card">
    <form method="post" action="<?= url('/admin/common-settings') ?>">
        <?= Auth::csrfField() ?>

        <h2 class="card-title">Site</h2>
        <label class="field"><span>Site name</span><input type="text" name="site_name" maxlength="40" value="<?= e($siteName) ?>" required></label>
        <label class="field"><span>Tagline</span><input type="text" name="site_tagline" maxlength="80" value="<?= e($siteTagline) ?>"></label>

        <h2 class="card-title" style="margin-top:24px">Feed &amp; Security</h2>
        <label class="field"><span>Feed post max length</span><input type="number" name="feed_max_length" min="50" max="2000" value="<?= (int)$feedMaxLen ?>" required></label>
        <label class="field"><span>OTP expiry (minutes)</span><input type="number" name="otp_expiry_minutes" min="2" max="60" value="<?= (int)$otpExpiry ?>" required></label>
        <label class="field"><span>Max login attempts</span><input type="number" name="login_max_attempts" min="3" max="20" value="<?= (int)$loginMax ?>" required></label>
        <label class="field"><span>Lockout duration (minutes)</span><input type="number" name="login_lockout_minutes" min="1" max="120" value="<?= (int)$loginLock ?>" required></label>

        <button class="btn btn-primary" type="submit">Save settings</button>
    </form>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
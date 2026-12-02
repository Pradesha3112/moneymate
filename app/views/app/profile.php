<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php require VIEW_PATH . '/layouts/navbar.php'; ?>

<main class="page">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

    <section class="card profile-card">
        <div class="profile-head">
            <div class="profile-avatar">
                <?php if (!empty($user['avatar_path'])): ?>
                    <img src="<?= e(UPLOAD_AVATAR_URL . '/' . basename($user['avatar_path'])) ?>" alt="Avatar">
                <?php else: ?>
                    <span><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h1 class="profile-name"><?= e($user['name']) ?></h1>
                <p class="profile-email"><?= e($user['email']) ?></p>
                <p class="muted small">Member since <?= e(date('M Y', strtotime($user['created_at']))) ?></p>
            </div>
            <div class="profile-actions">
                <a href="<?= url('/feed') ?>" class="btn btn-ghost">Open Feed</a>
                <a href="<?= url('/profile/password') ?>" class="btn btn-ghost">Change password</a>
                <form method="post" action="<?= url('/profile/avatar') ?>" enctype="multipart/form-data" class="avatar-upload">
                    <?= Auth::csrfField() ?>
                    <label class="btn btn-ghost file-btn">
                        Change avatar
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
        </div>

        <div class="profile-stats">
            <div class="stat"><span class="stat-label">Total Income</span><span class="stat-value amount-income"><?= e(inr($totalIncome)) ?></span></div>
            <div class="stat"><span class="stat-label">Total Expense</span><span class="stat-value amount-expense"><?= e(inr($totalExpense)) ?></span></div>
            <div class="stat"><span class="stat-label">Balance</span><span class="stat-value"><?= e(inr($totalIncome - $totalExpense)) ?></span></div>
        </div>
    </section>

    <?php
    $context = 'profile';
    require VIEW_PATH . '/partials/post_form.php';
    ?>

    <section class="page-head"><div><h2 class="page-title" style="font-size:20px">My Posts</h2></div></section>

    <?php if (!$myPosts): ?>
        <div class="card empty-state"><h2>No posts yet</h2><p>Use the form above to share your first update.</p></div>
    <?php else: ?>
        <div class="post-list">
            <?php foreach ($myPosts as $post): ?>
                <?php require VIEW_PATH . '/partials/post_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<div id="reportModal" class="modal-backdrop" hidden>
    <div class="modal">
        <h3 class="modal-title">Report post</h3>
        <form id="reportForm">
            <label class="field"><span>Reason</span><textarea name="reason" rows="3" maxlength="255" required></textarea></label>
            <div class="form-actions">
                <button type="button" class="btn btn-ghost" id="reportCancel">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit report</button>
            </div>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
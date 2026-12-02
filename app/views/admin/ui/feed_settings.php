<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>
<h1 class="page-title">Feed Settings</h1>
<p class="page-sub">Control community feed limits and global module visibility.</p>

<div class="card">
    <form method="post" action="<?= url('/admin/ui/feed') ?>">
        <?= Auth::csrfField() ?>
        
        <label class="field">
            <span>Posts Per Page</span>
            <input type="number" name="posts_per_page" value="<?= (int)$postsPerPage ?>" min="5" max="100">
        </label>

        <label class="field">
            <span>Pinned Announcement (Shows at top of Feed)</span>
            <textarea name="announcement" rows="2" maxlength="500" placeholder="e.g. Welcome to FinCircle! Please be respectful."><?= e($announcement) ?></textarea>
        </label>

        <div class="field">
            <span>Allowed Post Types</span>
            <div style="display:flex; gap:16px; margin-top:6px;">
                <label class="field-checkbox" style="margin:0;">
                    <input type="checkbox" name="allowed_types[]" value="income" <?= str_contains($allowedTypes, 'income') ? 'checked' : '' ?>> Income
                </label>
                <label class="field-checkbox" style="margin:0;">
                    <input type="checkbox" name="allowed_types[]" value="expense" <?= str_contains($allowedTypes, 'expense') ? 'checked' : '' ?>> Expense
                </label>
                <label class="field-checkbox" style="margin:0;">
                    <input type="checkbox" name="allowed_types[]" value="manual" <?= str_contains($allowedTypes, 'manual') ? 'checked' : '' ?>> Manual
                </label>
            </div>
        </div>
        
        <hr style="margin:24px 0; border:none; border-top:1px solid var(--border);">
        
        <label class="field-checkbox">
            <input type="checkbox" name="feed_enabled" <?= $feedEnabled ? 'checked' : '' ?>> 
            <span>Enable Community Feed Module</span>
        </label>
        
        <label class="field-checkbox">
            <input type="checkbox" name="dash_enabled" <?= $dashEnabled ? 'checked' : '' ?>> 
            <span>Enable Dashboard Module</span>
        </label>
        
        <button class="btn btn-primary" type="submit" style="margin-top: 20px;">Save Settings</button>
    </form>
</div>
<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">Default Feed Text</h1>
<p class="page-sub">These templates auto-fill the post composer when users pick <strong>Income</strong> or <strong>Expense</strong>.</p>

<div class="card">
    <div class="alert alert-success" style="margin-bottom:16px">
        <strong>Placeholders:</strong>
        <code>{amount}</code> · <code>{category}</code> · <code>{date}</code> · <code>{user}</code>
        — replaced automatically when the user creates a post.
    </div>

    <form method="post" action="<?= url('/admin/feed-settings') ?>">
        <?= Auth::csrfField() ?>

        <label class="field">
            <span>Income default text</span>
            <textarea name="default_feed_income_text" rows="3" maxlength="500" required><?= e($incomeTpl) ?></textarea>
            <small class="hint">Sample preview: <strong><?= e($sampleIncome) ?></strong></small>
        </label>

        <label class="field">
            <span>Expense default text</span>
            <textarea name="default_feed_expense_text" rows="3" maxlength="500" required><?= e($expenseTpl) ?></textarea>
            <small class="hint">Sample preview: <strong><?= e($sampleExpense) ?></strong></small>
        </label>

        <button class="btn btn-primary" type="submit">Save templates</button>
    </form>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
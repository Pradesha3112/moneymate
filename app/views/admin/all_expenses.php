<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="page-head">
    <div><h1 class="page-title">All Expenses</h1><p class="page-sub">Across all users.</p></div>
    <a class="btn btn-ghost" href="<?= url('/admin/all-expenses/export') ?>">⬇ Export CSV</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Title</th><th>Category</th><th>Date</th><th>Note</th></tr></thead>
            <tbody>
            <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= (int)$e['id'] ?></td>
                    <td><?= e($e['user_email']) ?></td>
                    <td class="right amount-expense"><?= e(inr((float)$e['amount'])) ?></td>
                    <td><?= e($e['title']) ?></td>
                    <td><?= e($e['cat_name'] ?? '—') ?></td>
                    <td><?= e(date('d M Y', strtotime($e['date']))) ?></td>
                    <td class="muted small"><?= e(mb_substr((string)($e['note'] ?? ''), 0, 40)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
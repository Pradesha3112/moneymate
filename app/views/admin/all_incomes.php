<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="page-head">
    <div><h1 class="page-title">All Incomes</h1><p class="page-sub">Across all users.</p></div>
    <a class="btn btn-ghost" href="<?= url('/admin/all-incomes/export') ?>">⬇ Export CSV</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>User</th><th>Amount</th><th>Source</th><th>Category</th><th>Date</th><th>Note</th></tr></thead>
            <tbody>
            <?php foreach ($incomes as $i): ?>
                <tr>
                    <td><?= (int)$i['id'] ?></td>
                    <td><?= e($i['user_email']) ?></td>
                    <td class="right amount-income"><?= e(inr((float)$i['amount'])) ?></td>
                    <td><?= e($i['source']) ?></td>
                    <td><?= e($i['cat_name'] ?? '—') ?></td>
                    <td><?= e(date('d M Y', strtotime($i['date']))) ?></td>
                    <td class="muted small"><?= e(mb_substr((string)($i['note'] ?? ''), 0, 40)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
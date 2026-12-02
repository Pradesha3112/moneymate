<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="page-head">
    <div>
        <h1 class="page-title">Users</h1>
        <p class="page-sub">Manage all registered users.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/users/export') ?>">⬇ Export CSV</a>
</div>

<form method="get" action="<?= url('/admin/users') ?>" class="search-bar">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search by name or email…">
    <button class="btn btn-primary" type="submit">Search</button>
    <?php if ($q): ?><a class="btn btn-ghost" href="<?= url('/admin/users') ?>">Clear</a><?php endif; ?>
</form>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Theme</th><th>Joined</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= e($u['name']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><span class="pill pill-<?= $u['role'] === 'admin' ? 'income' : 'private' ?>"><?= e($u['role']) ?></span></td>
                    <td><span class="pill <?= $u['status'] === 'active' ? 'pill-income' : 'pill-expense' ?>"><?= e($u['status']) ?></span></td>
                    <td><?= e($u['theme_pref']) ?></td>
                    <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                    <td class="row-actions">
                        <form method="post" action="<?= url('/admin/users/status') ?>" onsubmit="return confirm('Toggle this user status?');">
                            <?= Auth::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button class="mini-btn" type="submit"><?= $u['status'] === 'active' ? 'Suspend' : 'Activate' ?></button>
                        </form>
                        <form method="post" action="<?= url('/admin/users/role') ?>" onsubmit="return confirm('Change role?');">
                            <?= Auth::csrfField() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button class="mini-btn" type="submit"><?= $u['role'] === 'admin' ? 'Demote' : 'Promote' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
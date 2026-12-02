<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<div class="page-head">
    <div>
        <h1 class="page-title"><?= e(ucfirst($type)) ?> Categories</h1>
        <p class="page-sub">Manage default categories for <?= e($type) ?>.</p>
    </div>
</div>

<div class="two-col">
    <section class="card form-card">
        <h2 class="card-title">Add <?= e($type) ?> category</h2>
        <form method="post" action="<?= url('/admin/categories/create') ?>">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="type" value="<?= e($type) ?>">
            
            <label class="field">
                <span>Name</span>
                <input type="text" name="name" maxlength="60" required placeholder="e.g. <?= $type === 'income' ? 'Bonus' : 'Groceries' ?>">
            </label>
            
            <button class="btn btn-primary" type="submit">Add Category</button>
        </form>
    </section>

    <section class="card">
        <h2 class="card-title">Active Categories</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Owner</th><th></th></tr></thead>
                <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="3" class="muted">No categories found.</td></tr>
                <?php else: ?>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><strong><?= e($c['name']) ?></strong></td>
                            <td><?= $c['owner_email'] ? e($c['owner_email']) : '<span class="muted">System Default</span>' ?></td>
                            <td>
                                <?php if ($c['user_id'] === null): ?>
                                    <form method="post" action="<?= url('/admin/categories/delete') ?>" onsubmit="return confirm('Delete this category? Users will lose this option.');">
                                        <?= Auth::csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                        <button class="mini-btn danger" type="submit">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted small">User-owned</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
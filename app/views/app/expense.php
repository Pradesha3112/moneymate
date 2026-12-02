<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php require VIEW_PATH . '/layouts/navbar.php'; ?>

<main class="page">
    <section class="page-head">
        <div>
            <p class="eyebrow">Finance</p>
            <h1 class="page-title">Expense</h1>
            <p class="page-sub">Total spent: <strong><?= e(inr($total)) ?></strong></p>
        </div>
    </section>

    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

    <div class="two-col">
        <section class="card form-card">
            <h2 class="card-title"><?= $edit ? 'Edit Expense' : 'Add Expense' ?></h2>
            <form method="post" action="<?= url($edit ? '/expense/update' : '/expense') ?>" enctype="multipart/form-data">
                <?= Auth::csrfField() ?>
                <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>

                <?php 
                $customData = $edit && $edit['custom_data'] ? json_decode($edit['custom_data'], true) : [];
                foreach ($fields as $f): 
                    $val = '';
                    if ($edit) {
                        if (isset($edit[$f['field_key']])) $val = $edit[$f['field_key']];
                        elseif (isset($customData[$f['field_key']])) $val = $customData[$f['field_key']];
                    }
                    $req = $f['is_required'] ? 'required' : '';
                ?>
                    <label class="field">
                        <span><?= e($f['field_label']) ?></span>
                        <?php if ($f['field_type'] === 'text'): ?>
                            <input type="text" name="<?= e($f['field_key']) ?>" <?= $req ?> value="<?= e((string)$val) ?>" placeholder="<?= e($f['placeholder']) ?>">
                        <?php elseif ($f['field_type'] === 'number'): ?>
                            <input type="number" step="0.01" name="<?= e($f['field_key']) ?>" <?= $req ?> value="<?= e((string)$val) ?>" placeholder="<?= e($f['placeholder']) ?>">
                        <?php elseif ($f['field_type'] === 'date'): ?>
                            <input type="date" name="<?= e($f['field_key']) ?>" <?= $req ?> value="<?= e((string)($val ?: $today)) ?>">
                        <?php elseif ($f['field_type'] === 'textarea'): ?>
                            <textarea name="<?= e($f['field_key']) ?>" rows="2" <?= $req ?>><?= e((string)$val) ?></textarea>
                        <?php elseif ($f['field_type'] === 'select'): ?>
                            <select name="<?= e($f['field_key']) ?>">
                                <option value=""><?= e($f['placeholder'] ?: '— Select —') ?></option>
                                <?php if ($f['field_key'] === 'category_id'): ?>
                                    <?php foreach ($categories as $c): ?>
                                        <option value="<?= (int)$c['id'] ?>" <?= (int)$val === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <?php foreach (explode(',', $f['select_options'] ?? '') as $opt): ?>
                                        <option value="<?= e(trim($opt)) ?>" <?= $val === trim($opt) ? 'selected' : '' ?>><?= e(trim($opt)) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        <?php elseif ($f['field_type'] === 'image'): ?>
                            <input type="file" name="<?= e($f['field_key']) ?>" accept="image/*">
                            <?php if ($val): ?><small class="hint">Currently: <?= e(basename($val)) ?></small><?php endif; ?>
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit"><?= $edit ? 'Save changes' : 'Add expense' ?></button>
                    <?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('/expense') ?>">Cancel</a><?php endif; ?>
                </div>
            </form>
        </section>

        <section class="card">
            <h2 class="card-title">History</h2>
            <?php if (!$items): ?>
                <p class="muted">No expense recorded yet.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Date</th><th>Title</th><th>Category</th><th class="right">Amount</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($it['date']))) ?></td>
                                <td><?= e($it['title']) ?></td>
                                <td><?= e($it['category_name'] ?? '—') ?></td>
                                <td class="right amount-expense">− <?= e(inr((float)$it['amount'])) ?></td>
                                <td class="row-actions">
                                    <a class="mini-btn" href="<?= url('/expense?edit=' . (int)$it['id']) ?>">Edit</a>
                                    <form method="post" action="<?= url('/expense/delete') ?>" onsubmit="return confirm('Delete this expense?');">
                                        <?= Auth::csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                        <button class="mini-btn danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
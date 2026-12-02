<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">Reported Posts</h1>
<p class="page-sub">Moderate reported content.</p>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Reported</th><th>Post</th><th>Post Owner</th><th>Reporter</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= e(date('d M Y H:i', strtotime($r['created_at']))) ?></td>
                    <td class="muted small"><?= e(mb_substr($r['post_content'], 0, 60)) ?>…</td>
                    <td><?= e($r['post_owner_email']) ?></td>
                    <td><?= e($r['reporter_email']) ?></td>
                    <td><?= e($r['reason']) ?></td>
                    <td><span class="pill <?= $r['status'] === 'pending' ? 'pill-expense' : ($r['status'] === 'resolved' ? 'pill-income' : 'pill-private') ?>"><?= e($r['status']) ?></span></td>
                    <td class="row-actions">
                        <?php if ($r['status'] === 'pending'): ?>
                            <form method="post" action="<?= url('/admin/reports/resolve') ?>">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="status" value="resolved">
                                <button class="mini-btn" type="submit">Resolve</button>
                            </form>
                            <form method="post" action="<?= url('/admin/reports/resolve') ?>">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <input type="hidden" name="status" value="dismissed">
                                <button class="mini-btn" type="submit">Dismiss</button>
                            </form>
                            <form method="post" action="<?= url('/admin/postlog/delete') ?>" onsubmit="return confirm('Delete this post too?');">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['post_id'] ?>">
                                <button class="mini-btn danger" type="submit">Delete Post</button>
                            </form>
                        <?php else: ?>
                            <span class="muted small">Handled</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">Post Log</h1>
<p class="page-sub">All posts across the platform.</p>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>ID</th><th>Author</th><th>Content</th><th>Type</th><th>Vis</th><th>Likes</th><th>Comments</th><th>Reports</th><th>Created</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($posts as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= e($p['author_email']) ?></td>
                    <td class="muted small"><?= e(mb_substr($p['content'], 0, 60)) ?><?= mb_strlen($p['content']) > 60 ? '…' : '' ?></td>
                    <td><?= e($p['type']) ?></td>
                    <td><?= e($p['visibility']) ?></td>
                    <td><?= (int)$p['like_count'] ?></td>
                    <td><?= (int)$p['comment_count'] ?></td>
                    <td><?= (int)$p['report_count'] ?></td>
                    <td><?= e(date('d M Y H:i', strtotime($p['created_at']))) ?></td>
                    <td><?= $p['is_deleted'] ? '<span class="pill pill-expense">Deleted</span>' : '<span class="pill pill-income">Live</span>' ?></td>
                    <td>
                        <?php if ($p['is_deleted']): ?>
                            <form method="post" action="<?= url('/admin/postlog/restore') ?>">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button class="mini-btn" type="submit">Restore</button>
                            </form>
                        <?php else: ?>
                            <form method="post" action="<?= url('/admin/postlog/delete') ?>" onsubmit="return confirm('Delete this post?');">
                                <?= Auth::csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button class="mini-btn danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
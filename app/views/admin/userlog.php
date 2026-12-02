<?php require VIEW_PATH . '/layouts/admin_header.php'; ?>

<h1 class="page-title">User Log</h1>
<p class="page-sub">Activity stream (last 300 events).</p>

<form method="get" action="<?= url('/admin/userlog') ?>" class="search-bar">
    <input type="text" name="action" value="<?= e($action) ?>" placeholder="Filter action e.g. login, post.create…">
    <button class="btn btn-primary" type="submit">Filter</button>
    <?php if ($action): ?><a class="btn btn-ghost" href="<?= url('/admin/userlog') ?>">Clear</a><?php endif; ?>
</form>

<div class="card">
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Target</th><th>IP</th><th>UA</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $l): ?>
                <tr>
                    <td><?= e(date('d M Y H:i', strtotime($l['created_at']))) ?></td>
                    <td><?= e($l['user_name'] ?? '—') ?><br><span class="muted small"><?= e($l['user_email'] ?? '') ?></span></td>
                    <td><code><?= e($l['action']) ?></code></td>
                    <td><?= $l['target_type'] ? e($l['target_type']) . ' #' . (int)$l['target_id'] : '—' ?></td>
                    <td><?= e($l['ip'] ?? '—') ?></td>
                    <td><span class="muted small" title="<?= e($l['user_agent'] ?? '') ?>"><?= e(mb_substr((string)($l['user_agent'] ?? ''), 0, 30)) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/admin_footer.php'; ?>
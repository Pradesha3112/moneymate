<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php require VIEW_PATH . '/layouts/navbar.php'; ?>

<main class="page">
    <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

    <section class="page-head">
        <div>
            <p class="eyebrow">Community</p>
            <h1 class="page-title">Feed</h1>
            <p class="page-sub">See what others are sharing.</p>
        </div>
    </section>

    <!-- Pinned Announcement -->
    <?php if (!empty($pinnedAnnouncement)): ?>
        <div class="card" style="background: var(--primary); color: #fff; margin-bottom: 24px; border: none;">
            <div style="display:flex; gap:12px; align-items:flex-start;">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0; margin-top:2px;"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                    <strong style="display:block; margin-bottom:4px;">Announcement</strong>
                    <?= nl2br(e($pinnedAnnouncement)) ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $context = 'feed';
    $formAllowedTypes = $allowedTypes; // Pass allowed types to the form
    require VIEW_PATH . '/partials/post_form.php';
    ?>

    <?php if (!$posts): ?>
        <div class="card empty-state"><h2>No posts yet</h2><p>Be the first to share an update!</p></div>
    <?php else: ?>
        <div class="post-list">
            <?php foreach ($posts as $post): ?>
                <?php require VIEW_PATH . '/partials/post_card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination">
                <?php if ($page > 1): ?><a class="btn btn-ghost" href="<?= url('/feed?page=' . ($page - 1)) ?>">← Newer</a><?php endif; ?>
                <span class="muted">Page <?= (int)$page ?> of <?= (int)$totalPages ?></span>
                <?php if ($page < $totalPages): ?><a class="btn btn-ghost" href="<?= url('/feed?page=' . ($page + 1)) ?>">Older →</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</main>

<div id="reportModal" class="modal-backdrop" hidden>
    <div class="modal">
        <h3 class="modal-title">Report post</h3>
        <p class="muted small">Let us know why this post is inappropriate.</p>
        <form id="reportForm">
            <label class="field">
                <span>Reason</span>
                <textarea name="reason" rows="3" maxlength="255" required placeholder="Describe the issue…"></textarea>
            </label>
            <div class="form-actions">
                <button type="button" class="btn btn-ghost" id="reportCancel">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit report</button>
            </div>
        </form>
    </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
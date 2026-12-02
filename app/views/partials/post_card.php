<?php
/** $post = full row with author info + comments array + liked_by_me */
$isOwner  = Auth::id() === (int)$post['user_id'];
$initials = mb_strtoupper(mb_substr($post['author_name'], 0, 1));
$avatar   = !empty($post['author_avatar'])
    ? UPLOAD_AVATAR_URL . '/' . basename($post['author_avatar'])
    : null;
$postTime = date('d M Y, H:i', strtotime($post['created_at']));
?>
<article class="card post-card" data-post-id="<?= (int)$post['id'] ?>">
    <header class="post-head">
        <div class="post-avatar">
            <?php if ($avatar): ?><img src="<?= e($avatar) ?>" alt="">
            <?php else: ?><span><?= e($initials) ?></span><?php endif; ?>
        </div>
        <div class="post-meta">
            <span class="post-author"><?= e($post['author_name']) ?></span>
            <span class="post-time"><?= e($postTime) ?>
                <?php if ($post['visibility'] === 'private'): ?>
                    · <span class="pill pill-private">Private</span>
                <?php endif; ?>
                <?php if ($post['type'] !== 'manual'): ?>
                    · <span class="pill pill-<?= e($post['type']) ?>"><?= e(ucfirst($post['type'])) ?></span>
                <?php endif; ?>
            </span>
        </div>

        <div class="post-menu">
            <?php if ($isOwner): ?>
                <a class="mini-btn" href="<?= url('/post/' . (int)$post['id'] . '/edit') ?>">Edit</a>
                <form method="post" action="<?= url('/post/delete') ?>" onsubmit="return confirm('Delete this post?');">
                    <?= Auth::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">
                    <button class="mini-btn danger" type="submit">Delete</button>
                </form>
            <?php else: ?>
                <button class="mini-btn report-btn" data-post-id="<?= (int)$post['id'] ?>">Report</button>
            <?php endif; ?>
        </div>
    </header>

    <div class="post-body"><?= nl2br(e($post['content'])) ?></div>

    <div class="post-actions">
        <button class="like-btn <?= !empty($post['liked_by_me']) ? 'liked' : '' ?>"
                data-post-id="<?= (int)$post['id'] ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
            <span class="like-count"><?= (int)$post['like_count'] ?></span>
        </button>
        <button class="comment-toggle" data-post-id="<?= (int)$post['id'] ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span class="comment-count"><?= (int)$post['comment_count'] ?></span>
        </button>
    </div>

    <div class="post-comments" id="comments-<?= (int)$post['id'] ?>">
        <?php foreach ($post['comments'] as $c): ?>
            <div class="comment">
                <span class="comment-author"><?= e($c['author_name']) ?></span>
                <span class="comment-content"><?= nl2br(e($c['content'])) ?></span>
                <span class="comment-time"><?= e(date('d M, H:i', strtotime($c['created_at']))) ?></span>
            </div>
        <?php endforeach; ?>
        <form class="comment-form" data-post-id="<?= (int)$post['id'] ?>">
            <input type="text" name="comment" placeholder="Write a comment…" maxlength="400" required>
            <button class="mini-btn" type="submit">Send</button>
        </form>
    </div>
</article>
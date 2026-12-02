<?php require VIEW_PATH . '/layouts/header.php'; ?>
<?php require VIEW_PATH . '/layouts/navbar.php'; ?>

<main class="page">
    <?php if ($err = flash('error')): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

    <section class="card form-card" style="max-width:640px;margin:0 auto">
        <h1 class="page-title">Edit post</h1>
        <form method="post" action="<?= url('/post/update') ?>">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">

            <label class="field">
                <span>Content</span>
                <textarea name="content" rows="4" required maxlength="<?= (int)$maxFeedLen ?>"><?= e($post['content']) ?></textarea>
            </label>

      
            <div class="form-actions">
                <a class="btn btn-ghost" href="<?= url('/feed') ?>">Cancel</a>
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>
</main>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>
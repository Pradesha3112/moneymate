<?php
/** 
 * $prefill = ['income'=>'...','expense'=>'...'], 
 * $maxFeedLen = int, 
 * $context = 'feed'|'profile'
 * $formAllowedTypes = ['income', 'expense', 'manual'] 
 */
$context = $context ?? 'feed';
$allowed = $formAllowedTypes ?? ['income', 'expense', 'manual'];
?>
<section class="card post-form-card">
    <h2 class="card-title">Create a post</h2>
    <form method="post" action="<?= url('/feed/create') ?>" class="post-form" id="postForm">
        <?= Auth::csrfField() ?>

        <div class="post-type-row">
            <?php if (in_array('manual', $allowed)): ?>
                <label class="chip"><input type="radio" name="type" value="manual" checked> <span>Manual</span></label>
            <?php endif; ?>
            <?php if (in_array('income', $allowed)): ?>
                <label class="chip"><input type="radio" name="type" value="income" <?= !in_array('manual', $allowed) ? 'checked' : '' ?>> <span>Income</span></label>
            <?php endif; ?>
            <?php if (in_array('expense', $allowed)): ?>
                <label class="chip"><input type="radio" name="type" value="expense" <?= !in_array('manual', $allowed) && !in_array('income', $allowed) ? 'checked' : '' ?>> <span>Expense</span></label>
            <?php endif; ?>
        </div>

        <label class="field">
            <span>What's on your mind?</span>
            <textarea name="content" id="postContent" rows="3" required
                      maxlength="<?= (int)$maxFeedLen ?>"
                      data-prefill-income="<?= e($prefill['income']) ?>"
                      data-prefill-expense="<?= e($prefill['expense']) ?>"
                      data-prefill-manual=""
                      placeholder="Share an update..."></textarea>
            <small class="hint"><span id="charCount">0</span> / <?= (int)$maxFeedLen ?></small>
        </label>

        <div class="post-form-actions">
            <label class="field inline">
          
            </label>
            <button class="btn btn-primary" type="submit">Publish</button>
        </div>
    </form>
</section>

<script>
(function () {
    const form     = document.getElementById('postForm');
    if (!form) return;
    const ta       = document.getElementById('postContent');
    const counter  = document.getElementById('charCount');
    const prefill  = {
        manual:  ta.dataset.prefillManual  || '',
        income:  ta.dataset.prefillIncome  || '',
        expense: ta.dataset.prefillExpense || ''
    };
    
    // Get the currently checked radio button
    let currentType = form.querySelector('input[name="type"]:checked')?.value || 'manual';

    form.querySelectorAll('input[name="type"]').forEach(r => {
        r.addEventListener('change', () => {
            const newType = r.value;
            // Only replace if textarea is empty OR matches previous prefill
            const prevPrefill = prefill[currentType] || '';
            if (ta.value.trim() === '' || ta.value.trim() === prevPrefill.trim()) {
                ta.value = prefill[newType] || '';
                updateCount();
            }
            currentType = newType;
        });
    });

    function updateCount() { counter.textContent = ta.value.length; }
    ta.addEventListener('input', updateCount);
    updateCount();
})();
</script>
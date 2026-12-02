<?php require VIEW_PATH . '/layouts/header.php'; ?>
<div class="auth-wrap">
    <div class="auth-card admin-login-card">
        <div style="text-align:center;margin-bottom:8px">
            <span style="display:inline-block;background:var(--primary);color:#fff;padding:6px 14px;border-radius:8px;font-weight:700;font-size:13px">
                🛡️ ADMIN
            </span>
        </div>
        <h1 class="auth-title">Admin sign in</h1>
        <p class="auth-sub">Restricted area. Admin credentials required.</p>

        <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

        <form method="post" action="<?= url('/admin/login') ?>" novalidate>
            <?= Auth::csrfField() ?>
            <label class="field"><span>Email</span><input type="email" name="email" required autofocus autocomplete="email"></label>
            <label class="field">
                <span>Password</span>
                <div style="position:relative">
                    <input type="password" name="password" id="admin-password" required autocomplete="current-password" style="padding-right:44px;width:100%">
                    
                    <button type="button" id="toggle-password" aria-label="Show password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:4px;line-height:0;color:inherit;display:flex;align-items:center;justify-content:center;">
                        
                        <!-- Eye Strike-out Icon (Shown when password is hidden) -->
                        <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>

                        <!-- Eye Open Icon (Hidden by default, shown when password is visible) -->
                        <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>

                    </button>
                </div>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Sign in to Admin</button>
        </form>

        <p class="auth-foot"><a href="<?= url('/login') ?>">← Back to normal login</a></p>
    </div>
</div>
<script>
(function(){
    var input = document.getElementById('admin-password');
    var btn = document.getElementById('toggle-password');
    var eyeClosed = document.getElementById('eye-closed');
    var eyeOpen = document.getElementById('eye-open');
    
    if (!input || !btn) return;
    
    btn.addEventListener('click', function(){
        var show = input.type === 'password';
        
        // Toggle input type
        input.type = show ? 'text' : 'password';
        
        // Toggle SVG icons
        if (show) {
            eyeClosed.style.display = 'none';
            eyeOpen.style.display = 'block';
            btn.setAttribute('aria-label', 'Hide password');
        } else {
            eyeClosed.style.display = 'block';
            eyeOpen.style.display = 'none';
            btn.setAttribute('aria-label', 'Show password');
        }
    });
})();
</script>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>
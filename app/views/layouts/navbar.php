<?php
$current   = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
$current   = preg_replace('#^moneymate/?#', '', $current);
$user      = Auth::user();
$siteName  = site_setting('site_name', APP_NAME);

// Check module visibility
$uiModel = new UiSetting();
$feedEnabled = $uiModel->get('module_feed_enabled', '1') === '1';
$dashEnabled = $uiModel->get('module_dashboard_enabled', '1') === '1';
?>
<header class="navbar">
    <div class="navbar-inner">
        <a class="brand" href="<?= url($dashEnabled ? '/dashboard' : '/income') ?>">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="6" width="20" height="13" rx="2"/>
                    <path d="M2 10h20"/>
                    <circle cx="17" cy="14.5" r="1.3" fill="currentColor"/>
                </svg>
            </span>
            <span class="brand-text"><?= e($siteName) ?></span>
        </a>

        <nav class="nav-links" id="navLinks">
            <?php if ($dashEnabled): ?>
                <a href="<?= url('/dashboard') ?>" class="<?= $current === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <?php endif; ?>
            
            <a href="<?= url('/income') ?>"    class="<?= $current === 'income' ? 'active' : '' ?>">Income</a>
            <a href="<?= url('/expense') ?>"   class="<?= $current === 'expense' ? 'active' : '' ?>">Expense</a>
            
            <?php if ($feedEnabled): ?>
                <a href="<?= url('/feed') ?>"      class="<?= $current === 'feed' ? 'active' : '' ?>">Feed</a>
            <?php endif; ?>
            
            <a href="<?= url('/profile') ?>"   class="<?= $current === 'profile' ? 'active' : '' ?>">Profile</a>
        </nav>

        <div class="nav-actions">
            <button id="themeToggle" class="icon-btn" aria-label="Toggle theme" title="Toggle theme">
                <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                </svg>
                <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>

            <?php if ($user): ?>
                <div class="nav-user" tabindex="0">
                    <span class="avatar" aria-hidden="true">
                        <?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?>
                    </span>
                    <span class="nav-user-name"><?= e($user['name']) ?></span>
                    <div class="nav-dropdown">
                        <a href="<?= url('/profile') ?>">My Profile</a>
                        <?php if (Auth::isAdmin()): ?>
                            <a href="<?= url('/admin') ?>">Admin Panel</a>
                        <?php endif; ?>
                        <form method="post" action="<?= url('/logout') ?>">
                            <?= Auth::csrfField() ?>
                            <button type="submit" class="link-btn">Logout</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a class="btn btn-primary" href="<?= url('/login') ?>">Sign in</a>
            <?php endif; ?>

            <button id="navMenuBtn" class="icon-btn nav-menu-btn" aria-label="Menu">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
        </div>
    </div>
</header>
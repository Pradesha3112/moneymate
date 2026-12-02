<?php
$adminUser = $admin ?? Auth::user();
$active    = $activeNav ?? '';
$is        = fn(string $key) => $active === $key ? 'active' : '';
$siteName  = site_setting('site_name', APP_NAME);
?>
<!doctype html>
<html lang="en" data-theme="<?= e($adminUser['theme_pref'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin') ?> · <?= e(site_name()) ?> Admin</title>
    <link rel="stylesheet" href="<?= asset('css/theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="<?= url('/admin/dashboard') ?>">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2 4 6v6c0 5 3.5 9 8 10 4.5-1 8-5 8-10V6z"/>
                </svg>
            </span>
            <span><?= e(site_name()) ?> Admin</span>
        </a>

              <nav class="admin-nav">
            <a class="<?= $is('dashboard') ?>" href="<?= url('/admin/dashboard') ?>">Dashboard</a>
            
            <a class="<?= $is('income_categories') ?>" href="<?= url('/admin/income') ?>">Income</a>
            <a class="<?= $is('expense_categories') ?>" href="<?= url('/admin/expense') ?>">Expense</a>
            
            <a class="<?= $is('feed_settings') ?>" href="<?= url('/admin/feed-settings') ?>">Default Feed Text</a>
            <a class="<?= $is('site_settings') ?>" href="<?= url('/admin/site-settings') ?>">Site Settings</a>
            <a class="<?= $is('reports') ?>" href="<?= url('/admin/reports') ?>">Reports</a>

            <!-- NEW: FIELD CONTROL SECTION -->
            <details <?= str_starts_with($active, 'ui_') ? 'open' : '' ?>>
                <summary>Field Control</summary>
                <a class="<?= $is('ui_dashboard') ?>" href="<?= url('/admin/ui/dashboard') ?>">Dashboard Layout</a>
                <a class="<?= $is('ui_income') ?>" href="<?= url('/admin/ui/income') ?>">Income Form</a>
                <a class="<?= $is('ui_expense') ?>" href="<?= url('/admin/ui/expense') ?>">Expense Form</a>
                <a class="<?= $is('ui_feed') ?>" href="<?= url('/admin/ui/feed') ?>">Feed Settings</a>
            </details>

            <details <?= in_array($active, ['all_incomes','all_expenses','all_users'], true) ? 'open' : '' ?>>
                <summary>Others</summary>
                <a class="<?= $is('all_incomes') ?>" href="<?= url('/admin/all-incomes') ?>">All Incomes</a>
                <a class="<?= $is('all_expenses') ?>" href="<?= url('/admin/all-expenses') ?>">All Expenses</a>
                <a class="<?= $is('all_users') ?>" href="<?= url('/admin/users') ?>">All Users</a>
            </details>

            <a href="<?= url('/dashboard') ?>" style="margin-top: 16px; border-top: 1px solid var(--border); padding-top: 16px; border-radius: 0;">← Back to App</a>
        </nav>

        <form method="post" action="<?= url('/admin/logout') ?>" class="admin-logout">
            <?= Auth::csrfField() ?>
            <button type="submit" class="btn btn-ghost btn-block">Sign out</button>
        </form>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <button class="icon-btn admin-menu-btn" id="adminMenuBtn" aria-label="Menu">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
            </button>
            <div class="admin-topbar-right">
                <button id="themeToggle" class="icon-btn" aria-label="Toggle theme">
                    <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <span class="admin-user-badge"><?= e($adminUser['name']) ?></span>
            </div>
        </header>

        <div class="admin-content">
            <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($err = flash('error')):   ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
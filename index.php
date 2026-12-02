<?php
/**
 * MoneyMate — Front Controller (Phase 7)
 */

declare(strict_types=1);

// ---------- Load config + helpers ----------
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/core/helpers.php';
require_once __DIR__ . '/app/core/settings_helper.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Model.php';
require_once __DIR__ . '/app/core/Controller.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Router.php';
require_once __DIR__ . '/app/core/Mailer.php';

// ---------- Autoload models ----------
spl_autoload_register(function (string $class): void {
    $file = APP_PATH . '/models/' . $class . '.php';
    if (is_file($file)) require_once $file;
});

// ---------- Load app controllers ----------
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/DashboardController.php';
require_once __DIR__ . '/app/controllers/IncomeController.php';
require_once __DIR__ . '/app/controllers/ExpenseController.php';
require_once __DIR__ . '/app/controllers/ProfileController.php';
require_once __DIR__ . '/app/controllers/FeedController.php';

// ---------- Load admin controllers (base first) ----------
require_once __DIR__ . '/app/controllers/admin/AdminController.php';
require_once __DIR__ . '/app/controllers/admin/AdminAuthController.php';
require_once __DIR__ . '/app/controllers/admin/AdminDashboardController.php';
require_once __DIR__ . '/app/controllers/admin/AdminUsersController.php';
require_once __DIR__ . '/app/controllers/admin/AdminLogController.php';
require_once __DIR__ . '/app/controllers/admin/AdminFinanceController.php';
require_once __DIR__ . '/app/controllers/admin/AdminPostsController.php';
require_once __DIR__ . '/app/controllers/admin/AdminSettingsController.php';
require_once __DIR__ . '/app/controllers/admin/AdminUiController.php';
// ---------- Boot router ----------
$router = new Router();
require_once __DIR__ . '/config/routes.php';
$router->dispatch();
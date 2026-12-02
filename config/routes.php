<?php
/** MoneyMate — Route Map */

// ---------- Health ----------
$router->get('/health', function () {
    header('Content-Type: application/json');
    try {
        Database::getInstance()->query('SELECT 1');
        echo json_encode(['status' => 'ok', 'db' => 'up']);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'DB down']);
    }
});

// ---------- Auth ----------
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'doRegister']);
$router->get('/login',     [AuthController::class, 'showLogin']);
$router->post('/login',    [AuthController::class, 'doLogin']);
$router->post('/logout',   [AuthController::class, 'logout']);
$router->post('/theme',    [AuthController::class, 'toggleTheme']);

// ---------- App ----------
$router->get('/dashboard', [DashboardController::class, 'index']);

// Income
$router->get('/income',         [IncomeController::class, 'index']);
$router->post('/income',        [IncomeController::class, 'store']);
$router->post('/income/update', [IncomeController::class, 'update']);
$router->post('/income/delete', [IncomeController::class, 'destroy']);

// Expense
$router->get('/expense',         [ExpenseController::class, 'index']);
$router->post('/expense',        [ExpenseController::class, 'store']);
$router->post('/expense/update', [ExpenseController::class, 'update']);
$router->post('/expense/delete', [ExpenseController::class, 'destroy']);

// Profile
$router->get('/profile',              [ProfileController::class, 'index']);
$router->post('/profile/avatar',      [ProfileController::class, 'uploadAvatar']);

// Change password (OTP via email)
$router->get('/profile/password',         [ProfileController::class, 'showChangePwd']);
$router->post('/profile/password/send',   [ProfileController::class, 'sendOtp']);
$router->get('/profile/password/verify',  [ProfileController::class, 'showVerifyOtp']);
$router->post('/profile/password/verify', [ProfileController::class, 'verifyOtp']);

// Feed + Posts
$router->get('/feed',            [FeedController::class, 'index']);
$router->post('/feed/create',    [FeedController::class, 'store']);
$router->get('/post/{id}/edit',  [FeedController::class, 'showEdit']);
$router->post('/post/update',    [FeedController::class, 'update']);
$router->post('/post/delete',    [FeedController::class, 'destroy']);

// AJAX
$router->post('/api/like',    [FeedController::class, 'like']);
$router->post('/api/comment', [FeedController::class, 'comment']);
$router->post('/api/report',  [FeedController::class, 'report']);



// ==================================================
// ADMIN PANEL (Streamlined)
// ==================================================
$router->get('/admin',          [AdminAuthController::class, 'showLogin']);
$router->post('/admin/login',   [AdminAuthController::class, 'doLogin']);
$router->post('/admin/logout',  [AdminAuthController::class, 'logout']);

$router->get('/admin/dashboard', [AdminDashboardController::class, 'index']);

// Income & Expense Categories
$router->get('/admin/income',             [AdminFinanceController::class, 'income']);
$router->get('/admin/expense',            [AdminFinanceController::class, 'expense']);
$router->post('/admin/categories/create', [AdminFinanceController::class, 'createCategory']);
$router->post('/admin/categories/delete', [AdminFinanceController::class, 'deleteCategory']);

// Others (All Data)
$router->get('/admin/all-incomes',         [AdminFinanceController::class, 'allIncomes']);
$router->get('/admin/all-incomes/export',  [AdminFinanceController::class, 'exportIncomes']);
$router->get('/admin/all-expenses',        [AdminFinanceController::class, 'allExpenses']);
$router->get('/admin/all-expenses/export', [AdminFinanceController::class, 'exportExpenses']);

$router->get('/admin/users',        [AdminUsersController::class, 'index']);
$router->post('/admin/users/status',[AdminUsersController::class, 'toggleStatus']);
$router->post('/admin/users/role',  [AdminUsersController::class, 'toggleRole']);
$router->get('/admin/users/export', [AdminUsersController::class, 'exportCsv']);

// Reports
$router->get('/admin/reports',          [AdminPostsController::class, 'reports']);
$router->post('/admin/reports/resolve', [AdminPostsController::class, 'resolveReport']);

// Settings
$router->get('/admin/feed-settings',    [AdminSettingsController::class, 'feedSettings']);
$router->post('/admin/feed-settings',   [AdminSettingsController::class, 'saveFeedSettings']);
$router->get('/admin/site-settings',    [AdminSettingsController::class, 'commonSettings']);
$router->post('/admin/site-settings',   [AdminSettingsController::class, 'saveCommonSettings']);




// UI Configuration (Field Control)
$router->get('/admin/ui/dashboard',        [AdminUiController::class, 'dashboardSettings']);
$router->post('/admin/ui/dashboard',       [AdminUiController::class, 'saveDashboardSettings']);
$router->get('/admin/ui/feed',             [AdminUiController::class, 'feedSettings']);
$router->post('/admin/ui/feed',            [AdminUiController::class, 'saveFeedSettings']);
$router->get('/admin/ui/income',           [AdminUiController::class, 'formBuilderIncome']);
$router->get('/admin/ui/expense',          [AdminUiController::class, 'formBuilderExpense']);
$router->post('/admin/ui/form/order',      [AdminUiController::class, 'saveFormOrder']);
$router->post('/admin/ui/form/toggle',     [AdminUiController::class, 'toggleField']);
$router->post('/admin/ui/form/add',        [AdminUiController::class, 'addField']);
$router->post('/admin/ui/form/delete',     [AdminUiController::class, 'deleteField']);






// Users
$router->get('/admin/users',            [AdminUsersController::class, 'index']);
$router->post('/admin/users/status',    [AdminUsersController::class, 'toggleStatus']);
$router->post('/admin/users/role',      [AdminUsersController::class, 'toggleRole']);
$router->get('/admin/users/export',     [AdminUsersController::class, 'exportCsv']);

// User log
$router->get('/admin/userlog', [AdminLogController::class, 'index']);

// Finance
$router->get('/admin/incomes',           [AdminFinanceController::class, 'incomes']);
$router->get('/admin/incomes/export',    [AdminFinanceController::class, 'exportIncomes']);
$router->get('/admin/expenses',          [AdminFinanceController::class, 'expenses']);
$router->get('/admin/expenses/export',   [AdminFinanceController::class, 'exportExpenses']);
$router->get('/admin/categories',        [AdminFinanceController::class, 'categories']);
$router->post('/admin/categories/create',[AdminFinanceController::class, 'createCategory']);
$router->post('/admin/categories/delete',[AdminFinanceController::class, 'deleteCategory']);

// Posts & reports
$router->get('/admin/postlog',            [AdminPostsController::class, 'postlog']);
$router->post('/admin/postlog/delete',    [AdminPostsController::class, 'deletePost']);
$router->post('/admin/postlog/restore',   [AdminPostsController::class, 'restorePost']);
$router->get('/admin/reports',            [AdminPostsController::class, 'reports']);
$router->post('/admin/reports/resolve',   [AdminPostsController::class, 'resolveReport']);

// Settings
$router->get('/admin/feed-settings',   [AdminSettingsController::class, 'feedSettings']);
$router->post('/admin/feed-settings',  [AdminSettingsController::class, 'saveFeedSettings']);
$router->get('/admin/common-settings', [AdminSettingsController::class, 'commonSettings']);
$router->post('/admin/common-settings',[AdminSettingsController::class, 'saveCommonSettings']);


// ---------- Root redirect ----------
$router->get('/', function () {
    header('Location: ' . url(Auth::check() ? '/dashboard' : '/login'));
    exit;
});

// ---------- 404 ----------
$router->fallback(function () {
    http_response_code(404);
    require VIEW_PATH . '/errors/404.php';
});
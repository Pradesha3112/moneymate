<?php
declare(strict_types=1);

final class AdminDashboardController extends AdminController
{
    public function index(): void
    {
        $db = Database::getInstance();

        $stats = [
            'users'    => (int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'posts'    => (int)$db->query('SELECT COUNT(*) FROM posts WHERE is_deleted = 0')->fetchColumn(),
            'reports'  => (int)$db->query('SELECT COUNT(*) FROM reports WHERE status = "pending"')->fetchColumn(),
            'income'   => (float)$db->query('SELECT COALESCE(SUM(amount),0) FROM incomes')->fetchColumn(),
            'expense'  => (float)$db->query('SELECT COALESCE(SUM(amount),0) FROM expenses')->fetchColumn(),
        ];

        // Signups last 6 months
        $signupRows = $db->query(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') AS ym, COUNT(*) AS c
             FROM users
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY ym"
        )->fetchAll();
        $signupMap = [];
        foreach ($signupRows as $r) $signupMap[$r['ym']] = (int)$r['c'];

        $labels = [];
        $signupData = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime("first day of -$i month");
            $ym = date('Y-m', $ts);
            $labels[]     = date('M', $ts);
            $signupData[] = $signupMap[$ym] ?? 0;
        }

        $recentUsers = $db->query(
            'SELECT id, name, email, role, status, created_at FROM users ORDER BY id DESC LIMIT 6'
        )->fetchAll();

        $this->adminView('admin.dashboard', [
            'title'       => 'Admin Dashboard',
            'activeNav'   => 'dashboard',
            'stats'       => $stats,
            'chartLabels' => $labels,
            'chartSignups'=> $signupData,
            'recentUsers' => $recentUsers,
        ]);
    }
}
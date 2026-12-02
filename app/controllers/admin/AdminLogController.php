<?php
declare(strict_types=1);

final class AdminLogController extends AdminController
{
    public function index(): void
    {
        $db = Database::getInstance();
        $action = trim((string)($_GET['action'] ?? ''));
        $sql = 'SELECT l.*, u.name AS user_name, u.email AS user_email
                FROM activity_logs l
                LEFT JOIN users u ON u.id = l.user_id';
        $params = [];
        if ($action !== '') {
            $sql .= ' WHERE l.action LIKE ?';
            $params[] = '%' . $action . '%';
        }
        $sql .= ' ORDER BY l.id DESC LIMIT 300';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $this->adminView('admin.userlog', [
            'title'     => 'User Log',
            'activeNav' => 'userlog',
            'logs'      => $stmt->fetchAll(),
            'action'    => $action,
        ]);
    }
}
<?php
declare(strict_types=1);

final class AdminUsersController extends AdminController
{
    public function index(): void
    {
        $db  = Database::getInstance();
        $q   = trim((string)($_GET['q'] ?? ''));
        $sql = 'SELECT * FROM users';
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE name LIKE ? OR email LIKE ?';
            $params = ['%' . $q . '%', '%' . $q . '%'];
        }
        $sql .= ' ORDER BY id DESC LIMIT 500';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $this->adminView('admin.users', [
            'title'     => 'Users',
            'activeNav' => 'users',
            'users'     => $stmt->fetchAll(),
            'q'         => $q,
        ]);
    }

    public function toggleStatus(): void
    {
        $this->checkCsrf('/admin/users');
        $id = (int)($_POST['id'] ?? 0);
        $target = (new User())->find($id);
        if (!$target) {
            flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }
        if ($id === Auth::id()) {
            flash('error', 'You cannot suspend your own account.');
            $this->redirect('/admin/users');
        }
        $newStatus = $target['status'] === 'active' ? 'suspended' : 'active';
        (new User())->update($id, ['status' => $newStatus]);
        activity('admin.user_' . $newStatus, 'user', $id);
        flash('success', 'User ' . $newStatus . '.');
        $this->redirect('/admin/users');
    }

    public function toggleRole(): void
    {
        $this->checkCsrf('/admin/users');
        $id = (int)($_POST['id'] ?? 0);
        $target = (new User())->find($id);
        if (!$target) {
            flash('error', 'User not found.');
            $this->redirect('/admin/users');
        }
        if ($id === Auth::id()) {
            flash('error', 'You cannot change your own role.');
            $this->redirect('/admin/users');
        }
        $newRole = $target['role'] === 'admin' ? 'user' : 'admin';
        (new User())->update($id, ['role' => $newRole]);
        activity('admin.user_role_' . $newRole, 'user', $id);
        flash('success', 'User promoted to ' . $newRole . '.');
        $this->redirect('/admin/users');
    }

    public function exportCsv(): void
    {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT id, name, email, role, status, theme_pref, created_at FROM users ORDER BY id'
        )->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="users_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Name', 'Email', 'Role', 'Status', 'Theme', 'Created']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $r['name'], $r['email'], $r['role'], $r['status'], $r['theme_pref'], $r['created_at']]);
        }
        fclose($out);
        activity('admin.export_users');
        exit;
    }

    private function checkCsrf(string $redir): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect($redir);
        }
    }
}
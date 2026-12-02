<?php
declare(strict_types=1);

final class AdminFinanceController extends AdminController
{
    // ---------- Income Categories ----------
    public function income(): void
    {
        $this->renderCategories('income');
    }

    // ---------- Expense Categories ----------
    public function expense(): void
    {
        $this->renderCategories('expense');
    }

    private function renderCategories(string $type): void
    {
        $db = Database::getInstance();
        $stmt = $db->prepare(
            'SELECT c.*, u.email AS owner_email
             FROM categories c LEFT JOIN users u ON u.id = c.user_id
             WHERE c.type = ?
             ORDER BY c.name'
        );
        $stmt->execute([$type]);
        
        $this->adminView('admin.categories', [
            'title'      => ucfirst($type) . ' Categories',
            'activeNav'  => $type . '_categories',
            'type'       => $type,
            'categories' => $stmt->fetchAll(),
        ]);
    }

    public function createCategory(): void
    {
        $this->checkCsrf($_SERVER['HTTP_REFERER'] ?? '/admin');
        $name = trim((string)($_POST['name'] ?? ''));
        $type = in_array($_POST['type'] ?? '', ['income','expense'], true) ? $_POST['type'] : 'expense';

        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            flash('error', 'Category name must be 2–60 chars.');
            $this->redirect('/admin/' . $type);
        }
        (new Category())->insert([
            'user_id' => null,
            'name'    => $name,
            'type'    => $type,
        ]);
        activity('admin.category_create', 'category', 0);
        flash('success', 'Category added.');
        $this->redirect('/admin/' . $type);
    }

    public function deleteCategory(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        $cat = (new Category())->find($id);
        
        $this->checkCsrf('/admin/' . ($cat['type'] ?? 'income'));

        if (!$cat) {
            flash('error', 'Category not found.');
            $this->redirect('/admin');
        }
        if ($cat['user_id'] !== null) {
            flash('error', 'Cannot delete a user-owned category.');
            $this->redirect('/admin/' . $cat['type']);
        }
        (new Category())->delete($id);
        activity('admin.category_delete', 'category', $id);
        flash('success', 'Category deleted.');
        $this->redirect('/admin/' . $cat['type']);
    }

    // ---------- Others: All Incomes ----------
    public function allIncomes(): void
    {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT i.*, u.name AS user_name, u.email AS user_email, c.name AS cat_name
             FROM incomes i
             JOIN users u ON u.id = i.user_id
             LEFT JOIN categories c ON c.id = i.category_id
             ORDER BY i.date DESC, i.id DESC LIMIT 500'
        )->fetchAll();

        $this->adminView('admin.all_incomes', [
            'title'     => 'All Incomes',
            'activeNav' => 'all_incomes',
            'incomes'   => $rows,
        ]);
    }

    // ---------- Others: All Expenses ----------
    public function allExpenses(): void
    {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT e.*, u.name AS user_name, u.email AS user_email, c.name AS cat_name
             FROM expenses e
             JOIN users u ON u.id = e.user_id
             LEFT JOIN categories c ON c.id = e.category_id
             ORDER BY e.date DESC, e.id DESC LIMIT 500'
        )->fetchAll();

        $this->adminView('admin.all_expenses', [
            'title'     => 'All Expenses',
            'activeNav' => 'all_expenses',
            'expenses'  => $rows,
        ]);
    }

    public function exportIncomes(): void { $this->exportFinance('incomes'); }
    public function exportExpenses(): void { $this->exportFinance('expenses'); }

    private function exportFinance(string $type): void
    {
        $db = Database::getInstance();
        $table = $type === 'incomes' ? 'incomes' : 'expenses';
        $title = $type === 'incomes' ? 'source' : 'title';
        $rows = $db->query(
            "SELECT t.id, u.email AS user_email, t.amount, c.name AS cat_name, t.`$title` AS label, t.date, t.note
             FROM $table t
             JOIN users u ON u.id = t.user_id
             LEFT JOIN categories c ON c.id = t.category_id
             ORDER BY t.date DESC"
        )->fetchAll();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $table . '_' . date('Ymd_His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'User', 'Amount (INR)', 'Category', ucfirst($title), 'Date', 'Note']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['id'], $r['user_email'], $r['amount'], $r['cat_name'] ?? '', $r['label'], $r['date'], $r['note'] ?? '']);
        }
        fclose($out);
        activity('admin.export_' . $table);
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
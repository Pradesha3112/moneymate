<?php
declare(strict_types=1);

final class ExpenseController extends Controller
{
    private Expense $expenses;
    private Category $categories;

    public function __construct()
    {
        $this->expenses   = new Expense();
        $this->categories = new Category();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $edit   = $editId ? $this->expenses->findForUser($editId, $userId) : null;
        
        $formFields = new FormField();

        $this->view('app.expense', [
            'title'      => 'Expense',
            'user'       => Auth::user(),
            'items'      => $this->expenses->forUser($userId),
            'categories' => $this->categories->forUser($userId, 'expense'),
            'fields'     => $formFields->getForModule('expense'),
            'edit'       => $edit,
            'total'      => $this->expenses->totalForUser($userId),
            'today'      => date('Y-m-d'),
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $userId = Auth::id();
        $data   = $this->validate($_POST);

        if (isset($data['error'])) {
            flash('error', $data['error']);
            $this->redirect('/expense');
        }

        $customData = [];
        foreach ($_POST as $key => $val) {
            if (str_starts_with($key, 'custom_') && !empty($val)) {
                $customData[$key] = $val;
            }
        }

        $this->expenses->insert([
            'user_id'     => $userId,
            'category_id' => $data['category_id'],
            'amount'      => $data['amount'],
            'title'       => $data['title'],
            'date'        => $data['date'],
            'note'        => $data['note'],
            'custom_data' => !empty($customData) ? json_encode($customData) : null,
        ]);
        activity('expense.create', 'expense', 0);
        flash('success', 'Expense of ' . inr($data['amount']) . ' added.');
        $this->redirect('/expense');
    }

    public function update(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $existing = $this->expenses->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Expense not found.');
            $this->redirect('/expense');
        }

        $data = $this->validate($_POST);
        if (isset($data['error'])) {
            flash('error', $data['error']);
            $this->redirect('/expense?edit=' . $id);
        }

        $customData = [];
        foreach ($_POST as $key => $val) {
            if (str_starts_with($key, 'custom_') && !empty($val)) {
                $customData[$key] = $val;
            }
        }

        $this->expenses->update($id, [
            'category_id' => $data['category_id'],
            'amount'      => $data['amount'],
            'title'       => $data['title'],
            'date'        => $data['date'],
            'note'        => $data['note'],
            'custom_data' => !empty($customData) ? json_encode($customData) : null,
        ]);
        activity('expense.update', 'expense', $id);
        flash('success', 'Expense updated.');
        $this->redirect('/expense');
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $existing = $this->expenses->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Expense not found.');
            $this->redirect('/expense');
        }
        $this->expenses->delete($id);
        activity('expense.delete', 'expense', $id);
        flash('success', 'Expense deleted.');
        $this->redirect('/expense');
    }

    private function validate(array $in): array
    {
        $userId     = Auth::id();
        $amount     = (float)($in['amount'] ?? 0);
        $title      = trim((string)($in['title'] ?? ''));
        $date       = trim((string)($in['date'] ?? ''));
        $note       = trim((string)($in['note'] ?? ''));
        $categoryId = isset($in['category_id']) && $in['category_id'] !== ''
                    ? (int)$in['category_id'] : null;

        if ($amount <= 0 || $amount > 999999999999) return ['error' => 'Enter a valid amount.'];
        if (mb_strlen($title) < 2 || mb_strlen($title) > 120) return ['error' => 'Title must be 2–120 chars.'];
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) return ['error' => 'Invalid date.'];
        if (mb_strlen($note) > 1000) return ['error' => 'Note too long.'];
        if ($categoryId !== null && !$this->categories->findForUser($categoryId, $userId)) {
            return ['error' => 'Invalid category.'];
        }

        return compact('amount', 'title', 'date', 'note') + ['category_id' => $categoryId];
    }

    private function checkCsrf(): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect('/expense');
        }
    }
}
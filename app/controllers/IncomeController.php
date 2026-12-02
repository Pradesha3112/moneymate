<?php
declare(strict_types=1);

final class IncomeController extends Controller
{
    private Income $incomes;
    private Category $categories;

    public function __construct()
    {
        $this->incomes    = new Income();
        $this->categories = new Category();
    }

    public function index(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        $edit   = $editId ? $this->incomes->findForUser($editId, $userId) : null;
        
        $formFields = new FormField();

        $this->view('app.income', [
            'title'      => 'Income',
            'user'       => Auth::user(),
            'items'      => $this->incomes->forUser($userId),
            'categories' => $this->categories->forUser($userId, 'income'),
            'fields'     => $formFields->getForModule('income'),
            'edit'       => $edit,
            'total'      => $this->incomes->totalForUser($userId),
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
            $this->redirect('/income');
        }

        // Handle custom fields
        $customData = [];
        foreach ($_POST as $key => $val) {
            if (str_starts_with($key, 'custom_') && !empty($val)) {
                $customData[$key] = $val;
            }
        }

        $this->incomes->insert([
            'user_id'     => $userId,
            'category_id' => $data['category_id'],
            'amount'      => $data['amount'],
            'source'      => $data['source'],
            'date'        => $data['date'],
            'note'        => $data['note'],
            'custom_data' => !empty($customData) ? json_encode($customData) : null,
        ]);
        activity('income.create', 'income', 0);
        flash('success', 'Income of ' . inr($data['amount']) . ' added.');
        $this->redirect('/income');
    }

    public function update(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $existing = $this->incomes->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Income not found.');
            $this->redirect('/income');
        }

        $data = $this->validate($_POST);
        if (isset($data['error'])) {
            flash('error', $data['error']);
            $this->redirect('/income?edit=' . $id);
        }

        $customData = [];
        foreach ($_POST as $key => $val) {
            if (str_starts_with($key, 'custom_') && !empty($val)) {
                $customData[$key] = $val;
            }
        }

        $this->incomes->update($id, [
            'category_id' => $data['category_id'],
            'amount'      => $data['amount'],
            'source'      => $data['source'],
            'date'        => $data['date'],
            'note'        => $data['note'],
            'custom_data' => !empty($customData) ? json_encode($customData) : null,
        ]);
        activity('income.update', 'income', $id);
        flash('success', 'Income updated.');
        $this->redirect('/income');
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $this->checkCsrf();

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $existing = $this->incomes->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Income not found.');
            $this->redirect('/income');
        }
        $this->incomes->delete($id);
        activity('income.delete', 'income', $id);
        flash('success', 'Income deleted.');
        $this->redirect('/income');
    }

    private function validate(array $in): array
    {
        $userId     = Auth::id();
        $amount     = (float)($in['amount'] ?? 0);
        $source     = trim((string)($in['source'] ?? ''));
        $date       = trim((string)($in['date'] ?? ''));
        $note       = trim((string)($in['note'] ?? ''));
        $categoryId = isset($in['category_id']) && $in['category_id'] !== ''
                    ? (int)$in['category_id'] : null;

        if ($amount <= 0 || $amount > 999999999999) return ['error' => 'Enter a valid amount.'];
        if (mb_strlen($source) < 2 || mb_strlen($source) > 120) return ['error' => 'Source must be 2–120 chars.'];
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) return ['error' => 'Invalid date.'];
        if (mb_strlen($note) > 1000) return ['error' => 'Note too long.'];
        if ($categoryId !== null && !$this->categories->findForUser($categoryId, $userId)) {
            return ['error' => 'Invalid category.'];
        }

        return compact('amount', 'source', 'date', 'note') + ['category_id' => $categoryId];
    }

    private function checkCsrf(): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect('/income');
        }
    }
}
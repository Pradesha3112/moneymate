<?php
declare(strict_types=1);

final class Expense extends Model
{
    protected string $table = 'expenses';

    public function forUser(int $userId, int $limit = 100, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, c.name AS category_name
             FROM expenses e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.user_id = ?
             ORDER BY e.date DESC, e.id DESC
             LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function totalForUser(int $userId): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(amount),0) FROM expenses WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (float)$stmt->fetchColumn();
    }

    public function totalForMonth(int $userId, int $year, int $month): float
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(amount),0) FROM expenses
             WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?'
        );
        $stmt->execute([$userId, $year, $month]);
        return (float)$stmt->fetchColumn();
    }

    public function monthlyTotalsLast6(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(date,'%Y-%m') AS ym, SUM(amount) AS total
             FROM expenses
             WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY ym"
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
        $map = [];
        foreach ($rows as $r) $map[$r['ym']] = (float)$r['total'];
        return $map;
    }

    /** Expense breakdown by category (for doughnut) */
    public function byCategory(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(c.name, \'Uncategorized\') AS cat, SUM(e.amount) AS total
             FROM expenses e
             LEFT JOIN categories c ON c.id = e.category_id
             WHERE e.user_id = ?
             GROUP BY e.category_id
             ORDER BY total DESC
             LIMIT 8'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
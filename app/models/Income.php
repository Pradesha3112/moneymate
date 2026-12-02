<?php
declare(strict_types=1);

final class Income extends Model
{
    protected string $table = 'incomes';

    public function forUser(int $userId, int $limit = 100, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, c.name AS category_name
             FROM incomes i
             LEFT JOIN categories c ON c.id = i.category_id
             WHERE i.user_id = ?
             ORDER BY i.date DESC, i.id DESC
             LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM incomes WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function totalForUser(int $userId): float
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(amount),0) FROM incomes WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (float)$stmt->fetchColumn();
    }

    public function totalForMonth(int $userId, int $year, int $month): float
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(amount),0) FROM incomes
             WHERE user_id = ? AND YEAR(date) = ? AND MONTH(date) = ?'
        );
        $stmt->execute([$userId, $year, $month]);
        return (float)$stmt->fetchColumn();
    }

    public function monthlyTotalsLast6(int $userId): array
    {
        // Returns ['2025-06' => 12000.0, '2025-07' => ...] for last 6 months
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(date,'%Y-%m') AS ym, SUM(amount) AS total
             FROM incomes
             WHERE user_id = ? AND date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
             GROUP BY ym"
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll();
        $map = [];
        foreach ($rows as $r) $map[$r['ym']] = (float)$r['total'];
        return $map;
    }
}
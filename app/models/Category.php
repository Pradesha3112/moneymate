<?php
declare(strict_types=1);

final class Category extends Model
{
    protected string $table = 'categories';

    /** Categories visible to a user: system defaults + their own */
    public function forUser(int $userId, string $type): array
    {
        $type = $type === 'income' ? 'income' : 'expense';
        $stmt = $this->db->prepare(
            'SELECT * FROM categories
             WHERE type = ? AND (user_id IS NULL OR user_id = ?)
             ORDER BY user_id IS NULL DESC, name ASC'
        );
        $stmt->execute([$type, $userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM categories WHERE id = ? AND (user_id IS NULL OR user_id = ?) LIMIT 1'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }
}
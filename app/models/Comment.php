<?php
declare(strict_types=1);

final class Comment extends Model
{
    protected string $table = 'comments';

    public function forPost(int $postId, int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.name AS author_name, u.avatar_path AS author_avatar
             FROM comments c
             JOIN users u ON u.id = c.user_id
             WHERE c.post_id = ?
             ORDER BY c.created_at ASC
             LIMIT ' . (int)$limit
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public function countForPost(int $postId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM comments WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetchColumn();
    }
}
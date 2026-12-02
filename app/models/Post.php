<?php
declare(strict_types=1);

final class Post extends Model
{
    protected string $table = 'posts';

    /**
     * Public feed (only public, non-deleted), newest first.
     * Includes author info + counts + whether current viewer liked it.
     */
    public function feed(int $viewerId, int $limit = 20, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*,
                    u.name AS author_name, u.avatar_path AS author_avatar,
                    (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count,
                    EXISTS(SELECT 1 FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = ?) AS liked_by_me
             FROM posts p
             JOIN users u ON u.id = p.user_id
             WHERE p.visibility = "public" AND p.is_deleted = 0
             ORDER BY p.created_at DESC
             LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute([$viewerId]);
        return $stmt->fetchAll();
    }

    public function countFeed(): int
    {
        return (int)$this->db->query(
            'SELECT COUNT(*) FROM posts WHERE visibility = "public" AND is_deleted = 0'
        )->fetchColumn();
    }

    /** Posts authored by a specific user (including private, excluding deleted) */
    public function byUser(int $userId, int $limit = 50, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*,
                    u.name AS author_name, u.avatar_path AS author_avatar,
                    (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
                    (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count,
                    EXISTS(SELECT 1 FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = ?) AS liked_by_me
             FROM posts p
             JOIN users u ON u.id = p.user_id
             WHERE p.user_id = ? AND p.is_deleted = 0
             ORDER BY p.created_at DESC
             LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset
        );
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public function findForUser(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM posts WHERE id = ? AND user_id = ? AND is_deleted = 0 LIMIT 1'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM posts WHERE id = ? AND is_deleted = 0 LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Soft delete (keeps DB history for admin post log) */
    public function softDelete(int $id): void
    {
        $this->db->prepare('UPDATE posts SET is_deleted = 1 WHERE id = ?')->execute([$id]);
    }
}
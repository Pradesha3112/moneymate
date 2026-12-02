<?php
declare(strict_types=1);

final class Like extends Model
{
    protected string $table = 'likes';

    /** Toggle — returns true if now liked, false if now unliked */
    public function toggle(int $postId, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM likes WHERE post_id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$postId, $userId]);
        $row = $stmt->fetch();

        if ($row) {
            $this->db->prepare('DELETE FROM likes WHERE id = ?')->execute([$row['id']]);
            return false;
        }
        $this->db->prepare('INSERT INTO likes (post_id, user_id) VALUES (?, ?)')
                 ->execute([$postId, $userId]);
        return true;
    }

    public function countForPost(int $postId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM likes WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int)$stmt->fetchColumn();
    }
}
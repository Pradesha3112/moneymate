<?php
declare(strict_types=1);

final class Report extends Model
{
    protected string $table = 'reports';

    /** Has this user already reported this post and it's still pending? */
    public function hasPending(int $postId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM reports WHERE post_id = ? AND reported_by = ? AND status = "pending"'
        );
        $stmt->execute([$postId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
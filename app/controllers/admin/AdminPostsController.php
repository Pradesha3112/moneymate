<?php
declare(strict_types=1);

final class AdminPostsController extends AdminController
{
    public function postlog(): void
    {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT p.*, u.email AS author_email,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count,
                (SELECT COUNT(*) FROM reports r WHERE r.post_id = p.id) AS report_count
             FROM posts p
             JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC LIMIT 300'
        )->fetchAll();

        $this->adminView('admin.postlog', [
            'title'     => 'Post Log',
            'activeNav' => 'postlog',
            'posts'     => $rows,
        ]);
    }

    public function reports(): void
    {
        $db = Database::getInstance();
        $rows = $db->query(
            'SELECT r.*, p.content AS post_content, p.user_id AS post_owner,
                    u.name AS reporter_name, u.email AS reporter_email,
                    pu.email AS post_owner_email
             FROM reports r
             JOIN posts p ON p.id = r.post_id
             JOIN users u ON u.id = r.reported_by
             JOIN users pu ON pu.id = p.user_id
             ORDER BY r.status = "pending" DESC, r.created_at DESC LIMIT 300'
        )->fetchAll();

        $this->adminView('admin.reports', [
            'title'     => 'Reported Posts',
            'activeNav' => 'reports',
            'reports'   => $rows,
        ]);
    }

    public function resolveReport(): void
    {
        $this->checkCsrf('/admin/reports');
        $id = (int)($_POST['id'] ?? 0);
        $status = ($_POST['status'] ?? '') === 'resolved' ? 'resolved' : 'dismissed';

        $rep = (new Report())->find($id);
        if (!$rep) {
            flash('error', 'Report not found.');
            $this->redirect('/admin/reports');
        }
        (new Report())->update($id, [
            'status'      => $status,
            'resolved_by' => Auth::id(),
            'resolved_at' => now(),
        ]);
        activity('admin.report_' . $status, 'report', $id);
        flash('success', 'Report ' . $status . '.');
        $this->redirect('/admin/reports');
    }

    public function deletePost(): void
    {
        $this->checkCsrf('/admin/postlog');
        $id = (int)($_POST['id'] ?? 0);
        $post = (new Post())->find($id);
        if (!$post) {
            flash('error', 'Post not found.');
            $this->redirect('/admin/postlog');
        }
        (new Post())->softDelete($id);
        activity('admin.post_delete', 'post', $id);
        flash('success', 'Post removed.');
        $this->redirect('/admin/postlog');
    }

    public function restorePost(): void
    {
        $this->checkCsrf('/admin/postlog');
        $id = (int)($_POST['id'] ?? 0);
        Database::getInstance()->prepare('UPDATE posts SET is_deleted = 0 WHERE id = ?')->execute([$id]);
        activity('admin.post_restore', 'post', $id);
        flash('success', 'Post restored.');
        $this->redirect('/admin/postlog');
    }

    private function checkCsrf(string $redir): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect($redir);
        }
    }
}
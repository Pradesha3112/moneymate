<?php
declare(strict_types=1);

final class FeedController extends Controller
{
    private Post $posts;
    private Like $likes;
    private Comment $comments;
    private Report $reports;
    private Setting $settings;
    private Income $incomes;
    private Expense $expenses;

    public function __construct()
    {
        $this->posts    = new Post();
        $this->likes    = new Like();
        $this->comments = new Comment();
        $this->reports  = new Report();
        $this->settings = new Setting();
        $this->incomes  = new Income();
        $this->expenses = new Expense();
    }

       public function index(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        
        $ui = new UiSetting();
        
        // Check if Feed is enabled
        if ($ui->get('module_feed_enabled', '1') === '0') {
            flash('error', 'The community feed is currently disabled.');
            $this->redirect('/dashboard');
        }

        $page   = max(1, (int)($_GET['page'] ?? 1));
        
        // Use the dynamic limit from Admin Settings
        $limit  = (int)$ui->get('feed_posts_per_page', '20');
        $offset = ($page - 1) * $limit;

        $posts = $this->posts->feed($userId, $limit, $offset);
        // Attach comments for each post
        foreach ($posts as &$p) {
            $p['comments'] = $this->comments->forPost((int)$p['id'], 20);
        }
        unset($p);

        $total     = $this->posts->countFeed();
        $totalPages = max(1, (int)ceil($total / $limit));

        $this->view('app.feed', [
            'title'              => 'Feed',
            'user'               => Auth::user(),
            'posts'              => $posts,
            'page'               => $page,
            'totalPages'         => $totalPages,
            'prefill'            => $this->buildPrefill($userId),
            'maxFeedLen'         => (int)$this->settings->get('feed_max_length', '500'),
            'pinnedAnnouncement' => $ui->get('feed_pinned_announcement', ''),
            'allowedTypes'       => explode(',', $ui->get('feed_allowed_types', 'income,expense,manual')),
        ]);
    }

      /** Build the prefilled default text for the create-post form */
    private function buildPrefill(int $userId): array
    {
        $user = Auth::user();
        
        // Fetch real totals from the database!
        $totalIncome  = $this->incomes->totalForUser($userId);
        $totalExpense = $this->expenses->totalForUser($userId);

        $vars = [
            'user' => $user['name'], 
            'date' => date('d M Y'),
            'amount' => '₹' . number_format($totalIncome, 2), // Use real income!
            'category' => 'General'
        ];

        $incTpl = $this->settings->get('default_feed_income_text', 'I earned {amount} today 🎉');
        
        $expVars = $vars;
        $expVars['amount'] = '₹' . number_format($totalExpense, 2); // Use real expense!
        
        $expTpl = $this->settings->get('default_feed_expense_text', 'I spent {amount} on {category}');

        return [
            'income'  => Setting::renderTemplate($incTpl, $vars),
            'expense' => Setting::renderTemplate($expTpl, $expVars),
        ];
    }

    // ---------- Create post ----------
    public function store(): void
    {
        Auth::requireLogin();
        $this->checkCsrf('/feed');

        $userId = Auth::id();
        $content = trim((string)($_POST['content'] ?? ''));
        $type    = in_array($_POST['type'] ?? '', ['income','expense','manual'], true)
                 ? $_POST['type'] : 'manual';
        $visibility = ($_POST['visibility'] ?? 'public') === 'private' ? 'private' : 'public';

        $maxLen = (int)$this->settings->get('feed_max_length', '500');
        if ($content === '') {
            flash('error', 'Post content cannot be empty.');
            $this->redirect('/feed');
        }
        if (mb_strlen($content) > $maxLen) {
            flash('error', "Post cannot exceed {$maxLen} characters.");
            $this->redirect('/feed');
        }

        $this->posts->insert([
            'user_id'    => $userId,
            'content'    => $content,
            'type'       => $type,
            'visibility' => $visibility,
            'is_deleted' => 0,
        ]);
        activity('post.create', 'post', 0);
        flash('success', 'Post published!');
        $this->redirect('/feed');
    }

    // ---------- Edit post ----------
    public function showEdit(string $id): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $postId = (int) $id;
        
        $post = $this->posts->findForUser($postId, $userId);
        if (!$post) {
            flash('error', 'Post not found or not yours.');
            $this->redirect('/feed');
        }
        $this->view('app.post_edit', [
            'title'      => 'Edit post',
            'user'       => Auth::user(),
            'post'       => $post,
            'maxFeedLen' => (int)$this->settings->get('feed_max_length', '500'),
        ]);
    }

    public function update(): void
    {
        Auth::requireLogin();
        $this->checkCsrf('/feed');

        $userId = Auth::id();
        $id = (int)($_POST['id'] ?? 0);
        $existing = $this->posts->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Post not found or not yours.');
            $this->redirect('/feed');
        }

        $content = trim((string)($_POST['content'] ?? ''));
        $visibility = ($_POST['visibility'] ?? 'public') === 'private' ? 'private' : 'public';
        $maxLen = (int)$this->settings->get('feed_max_length', '500');

        if ($content === '' || mb_strlen($content) > $maxLen) {
            flash('error', "Content must be 1–{$maxLen} characters.");
            $this->redirect('/post/' . $id . '/edit');
        }

        $this->posts->update($id, ['content' => $content, 'visibility' => $visibility]);
        activity('post.update', 'post', $id);
        flash('success', 'Post updated.');
        $this->redirect('/feed');
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $this->checkCsrf('/feed');

        $userId = Auth::id();
        $id = (int)($_POST['id'] ?? 0);
        $existing = $this->posts->findForUser($id, $userId);
        if (!$existing) {
            flash('error', 'Post not found or not yours.');
            $this->redirect('/feed');
        }
        $this->posts->softDelete($id);
        activity('post.delete', 'post', $id);
        flash('success', 'Post deleted.');
        $this->redirect('/feed');
    }

    // ---------- AJAX: Like ----------
    public function like(): void
    {
        Auth::requireLogin();
        $input = $this->jsonInput();
        if (!Auth::validateCsrf($input[CSRF_TOKEN_NAME] ?? null)) {
            $this->json(['ok' => false, 'msg' => 'csrf'], 419);
        }
        $postId = (int)($input['post_id'] ?? 0);
        if (!$this->posts->find($postId)) {
            $this->json(['ok' => false, 'msg' => 'not_found'], 404);
        }
        $liked = $this->likes->toggle($postId, Auth::id());
        $count = $this->likes->countForPost($postId);
        $this->json(['ok' => true, 'liked' => $liked, 'count' => $count]);
    }

    // ---------- AJAX: Comment ----------
    public function comment(): void
    {
        Auth::requireLogin();
        $input = $this->jsonInput();
        if (!Auth::validateCsrf($input[CSRF_TOKEN_NAME] ?? null)) {
            $this->json(['ok' => false, 'msg' => 'csrf'], 419);
        }
        $postId  = (int)($input['post_id'] ?? 0);
        $content = trim((string)($input['content'] ?? ''));

        if (!$this->posts->find($postId)) {
            $this->json(['ok' => false, 'msg' => 'not_found'], 404);
        }
        if ($content === '' || mb_strlen($content) > 400) {
            $this->json(['ok' => false, 'msg' => 'Comment must be 1–400 characters.'], 422);
        }

        $id = $this->comments->insert([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'content' => $content,
        ]);
        activity('comment.create', 'comment', $id);

        $this->json([
            'ok' => true,
            'comment' => [
                'id'            => $id,
                'content'       => $content,
                'author_name'   => Auth::user()['name'],
                'author_avatar' => Auth::user()['avatar_path'] ?? null,
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            'count' => $this->comments->countForPost($postId),
        ]);
    }

    // ---------- AJAX: Report ----------
    public function report(): void
    {
        Auth::requireLogin();
        $input = $this->jsonInput();
        if (!Auth::validateCsrf($input[CSRF_TOKEN_NAME] ?? null)) {
            $this->json(['ok' => false, 'msg' => 'csrf'], 419);
        }
        $postId = (int)($input['post_id'] ?? 0);
        $reason = trim((string)($input['reason'] ?? ''));

        if (!$this->posts->find($postId)) {
            $this->json(['ok' => false, 'msg' => 'not_found'], 404);
        }
        if (mb_strlen($reason) < 3 || mb_strlen($reason) > 255) {
            $this->json(['ok' => false, 'msg' => 'Reason must be 3–255 characters.'], 422);
        }
        if ($this->reports->hasPending($postId, Auth::id())) {
            $this->json(['ok' => false, 'msg' => 'You already reported this post.'], 409);
        }

        $id = $this->reports->insert([
            'post_id'     => $postId,
            'reported_by' => Auth::id(),
            'reason'      => $reason,
            'status'      => 'pending',
        ]);
        activity('post.report', 'report', $id);
        $this->json(['ok' => true, 'msg' => 'Report submitted. Thank you.']);
    }

    private function checkCsrf(string $redirectTo): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect($redirectTo);
        }
    }
}
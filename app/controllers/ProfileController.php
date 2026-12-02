<?php
declare(strict_types=1);

final class ProfileController extends Controller
{
    private User $users;
    private Income $incomes;
    private Expense $expenses;
    private Otp $otps;

    public function __construct()
    {
        $this->users    = new User();
        $this->incomes  = new Income();
        $this->expenses = new Expense();
        $this->otps     = new Otp();
    }

    // ---------- Profile page ----------
    public function index(): void
    {
        Auth::requireLogin();
        $userId = Auth::id();
        $user   = $this->users->find($userId);

        // Fetch user's posts
        $postM = new Post();
        $commentM = new Comment();
        $myPosts = $postM->byUser($userId, 30);
        foreach ($myPosts as &$p) {
            $p['comments'] = $commentM->forPost((int)$p['id'], 10);
        }
        unset($p);

        // --- Build prefills for the post form (using REAL amounts) ---
        $settingM = new Setting();
        
        // 1. Get real totals
        $realIncome  = $this->incomes->totalForUser($userId);
        $realExpense = $this->expenses->totalForUser($userId);

        // 2. Get the latest expense category (for dynamic prefill)
        $latestExpense = $this->expenses->forUser($userId, 1);
        $expCat = !empty($latestExpense) && $latestExpense[0]['category_name'] 
            ? $latestExpense[0]['category_name'] 
            : 'General';

        // 3. Setup the variables to replace inside the templates
        $incVars = [
            'user'     => $user['name'], 
            'date'     => date('d M Y'), 
            'amount'   => inr($realIncome), 
            'category' => '' // Income usually doesn't have a specific category in the text
        ];
        
        $expVars = [
            'user'     => $user['name'], 
            'date'     => date('d M Y'), 
            'amount'   => inr($realExpense), 
            'category' => $expCat
        ];

        // 4. Render the templates
        $prefill = [
            'income'  => Setting::renderTemplate($settingM->get('default_feed_income_text',  'I earned {amount} today 🎉'), $incVars),
            'expense' => Setting::renderTemplate($settingM->get('default_feed_expense_text', 'I spent {amount} on {category}'), $expVars),
        ];

        $this->view('app.profile', [
            'title'        => 'Profile',
            'user'         => $user,
            'totalIncome'  => $realIncome,
            'totalExpense' => $realExpense,
            'myPosts'      => $myPosts,
            'prefill'      => $prefill,
            'maxFeedLen'   => (int)$settingM->get('max_feed_length', '500'),
        ]);
    }

    // ---------- Avatar upload ----------
    public function uploadAvatar(): void
    {
        Auth::requireLogin();
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect('/profile');
        }

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Please choose an image to upload.');
            $this->redirect('/profile');
        }

        $file = $_FILES['avatar'];
        if ($file['size'] > AVATAR_MAX_BYTES) {
            flash('error', 'Image must be under 2 MB.');
            $this->redirect('/profile');
        }

        // Verify real MIME (not extension)
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $map = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($map[$mimeType])) {
            flash('error', 'Only JPG, PNG or WebP images are allowed.');
            $this->redirect('/profile');
        }

        // Make sure directory exists
        if (!is_dir(UPLOAD_AVATAR_DIR)) {
            @mkdir(UPLOAD_AVATAR_DIR, 0755, true);
        }

        $userId  = Auth::id();
        $ext     = $map[$mimeType];
        $fname   = 'u' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destAbs = UPLOAD_AVATAR_DIR . '/' . $fname;
        $destRel = 'avatars/' . $fname;

        if (!move_uploaded_file($file['tmp_name'], $destAbs)) {
            flash('error', 'Could not save the uploaded file.');
            $this->redirect('/profile');
        }

        // Delete previous avatar
        $current = $this->users->find($userId);
        if (!empty($current['avatar_path'])) {
            $old = UPLOAD_AVATAR_DIR . '/' . basename($current['avatar_path']);
            if (is_file($old)) @unlink($old);
        }

        $this->users->updateAvatar($userId, $destRel);
        $_SESSION['user']['avatar_path'] = $destRel;

        flash('success', 'Avatar updated.');
        $this->redirect('/profile');
    }

    // ---------- Change password: request OTP ----------
    public function showChangePwd(): void
    {
        Auth::requireLogin();
        $this->view('auth.change_pwd_request', [
            'title' => 'Change password',
            'user'  => Auth::user(),
        ]);
    }

    public function sendOtp(): void
    {
        Auth::requireLogin();
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect('/profile/password');
        }

        $userId = Auth::id();
        $user   = $this->users->find($userId);

        // Cooldown: 60 seconds between sends
        if ($this->otps->recentlyIssued($userId, 'change_pwd', 60)) {
            flash('error', 'Please wait a minute before requesting another code.');
            $this->redirect('/profile/password/verify');
        }

        $code = $this->otps->issue($userId, 'change_pwd');

        try {
            Mailer::send(
                $user['email'],
                $user['name'],
                site_setting('site_name', APP_NAME) . ' — Your password change code',
                Mailer::otpEmailHtml($user['name'], $code, OTP_EXPIRY_MINUTES),
                "Hi {$user['name']},\n\nYour password change code is: {$code}\nIt expires in " . OTP_EXPIRY_MINUTES . " minutes.\n\nIf you didn't request this, ignore this email."
            );
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('/profile/password');
        }

        $_SESSION['pwd_change_started_at'] = time();
        flash('success', 'A 6-digit code was sent to ' . $user['email'] . '. It expires in ' . OTP_EXPIRY_MINUTES . ' minutes.');
        $this->redirect('/profile/password/verify');
    }

    // ---------- Change password: verify + set new ----------
    public function showVerifyOtp(): void
    {
        Auth::requireLogin();
        // Require that they requested an OTP first
        if (empty($_SESSION['pwd_change_started_at']) ||
            time() - $_SESSION['pwd_change_started_at'] > OTP_EXPIRY_MINUTES * 60 + 60) {
            flash('error', 'Please request a new password change code.');
            $this->redirect('/profile/password');
        }
        $this->view('auth.change_pwd_verify', [
            'title' => 'Enter code',
            'user'  => Auth::user(),
        ]);
    }

    public function verifyOtp(): void
    {
        Auth::requireLogin();
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            $this->redirect('/profile/password');
        }

        $userId   = Auth::id();
        $code     = trim((string)($_POST['code'] ?? ''));
        $newPwd   = (string)($_POST['new_password'] ?? '');
        $confirm  = (string)($_POST['confirm_password'] ?? '');

        if (!preg_match('/^\d{6}$/', $code)) {
            flash('error', 'Enter the 6-digit code from your email.');
            $this->redirect('/profile/password/verify');
        }
        if ($newPwd !== $confirm) {
            flash('error', 'New passwords do not match.');
            $this->redirect('/profile/password/verify');
        }

        if (!$this->otps->verify($userId, $code, 'change_pwd')) {
            flash('error', 'Invalid or expired code. Please try again.');
            $this->redirect('/profile/password/verify');
        }

        try {
            $this->users->updatePassword($userId, $newPwd);
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            $this->redirect('/profile/password/verify');
        }

        unset($_SESSION['pwd_change_started_at']);
        flash('success', 'Password updated successfully.');
        $this->redirect('/profile');
    }
}
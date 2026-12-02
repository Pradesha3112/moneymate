<?php
declare(strict_types=1);

final class AdminAuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function showLogin(): void
    {
        if (Auth::isAdmin()) {
            header('Location: ' . url('/admin/dashboard'));
            exit;
        }
        $this->view('admin.login', ['title' => 'Admin Login']);
    }

    public function doLogin(): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired.');
            header('Location: ' . url('/admin'));
            exit;
        }
        $email = (string)($_POST['email'] ?? '');
        $pass  = (string)($_POST['password'] ?? '');

        if ($this->users->isRateLimited($email)) {
            flash('error', 'Too many attempts. Try again in ' . LOGIN_LOCKOUT_MINUTES . ' minutes.');
            header('Location: ' . url('/admin'));
            exit;
        }

        try {
            $user = $this->users->attemptLogin($email, $pass);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            header('Location: ' . url('/admin'));
            exit;
        }

        if (!$user) {
            flash('error', 'Invalid credentials.');
            header('Location: ' . url('/admin'));
            exit;
        }
        if ($user['role'] !== 'admin') {
            // Do not log them in for admin; do not reveal whether creds were valid
            flash('error', 'Access denied. Admin credentials required.');
            header('Location: ' . url('/admin'));
            exit;
        }

        Auth::login($user);
        activity('admin.login', 'admin', (int)$user['id']);
        flash('success', 'Welcome, ' . $user['name'] . '!');
        header('Location: ' . url('/admin/dashboard'));
        exit;
    }

    public function logout(): void
    {
        activity('admin.logout', 'admin', Auth::id() ?? 0);
        Auth::logout();
        flash('success', 'Signed out of admin.');
        header('Location: ' . url('/admin'));
        exit;
    }
}
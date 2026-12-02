<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    // ---------- Register ----------
    public function showRegister(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->view('auth.register', [
            'title' => 'Create account',
        ]);
    }

    public function doRegister(): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired. Try again.');
            $this->redirect('/register');
        }
        try {
            $id = $this->users->register(
                (string)($_POST['name'] ?? ''),
                (string)($_POST['email'] ?? ''),
                (string)($_POST['password'] ?? '')
            );
            $user = $this->users->find($id);
            Auth::login($user);
            flash('success', 'Welcome to MoneyMate, ' . $user['name'] . '!');
            $this->redirect('/dashboard');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
            $_SESSION['_old'] = ['name' => $_POST['name'] ?? '', 'email' => $_POST['email'] ?? ''];
            $this->redirect('/register');
        }
    }

    // ---------- Login ----------
    public function showLogin(): void
    {
        if (Auth::check()) $this->redirect('/dashboard');
        $this->view('auth.login', ['title' => 'Sign in']);
    }

    public function doLogin(): void
    {
        if (!Auth::validateCsrf($_POST[CSRF_TOKEN_NAME] ?? null)) {
            flash('error', 'Security token expired. Try again.');
            $this->redirect('/login');
        }
        $email = (string)($_POST['email'] ?? '');
        $pass  = (string)($_POST['password'] ?? '');

        if ($this->users->isRateLimited($email)) {
            flash('error', 'Too many attempts. Try again in ' . LOGIN_LOCKOUT_MINUTES . ' minutes.');
            $this->redirect('/login');
        }

        try {
            $user = $this->users->attemptLogin($email, $pass);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            $this->redirect('/login');
        }

        if (!$user) {
            flash('error', 'Invalid email or password.');
            $_SESSION['_old'] = ['email' => $email];
            $this->redirect('/login');
        }

        Auth::login($user);
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        $this->redirect('/dashboard');
    }

    // ---------- Logout ----------
    public function logout(): void
    {
        activity('user.logout', 'user', Auth::id() ?? 0);
        Auth::logout();
        flash('success', 'You have been logged out.');
        $this->redirect('/login');
    }

    // ---------- Theme toggle (AJAX POST) ----------
    public function toggleTheme(): void
    {
        $input = $this->jsonInput();
        if (!Auth::validateCsrf($input[CSRF_TOKEN_NAME] ?? ($_POST[CSRF_TOKEN_NAME] ?? null))) {
            $this->json(['ok' => false, 'msg' => 'bad csrf'], 419);
        }
        $theme = ($input['theme'] ?? '') === 'dark' ? 'dark' : 'light';
        if (Auth::check()) {
            $this->users->updateTheme(Auth::id(), $theme);
            $_SESSION['user']['theme_pref'] = $theme;
        }
        $this->json(['ok' => true, 'theme' => $theme]);
    }
}
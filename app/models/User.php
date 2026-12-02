<?php
declare(strict_types=1);

final class User extends Model
{
    protected string $table = 'users';

    /** Find by email */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Register a new user. Returns inserted ID.
     * Throws on duplicate email or invalid input.
     */
    public function register(string $name, string $email, string $password): int
    {
        $name  = trim($name);
        $email = strtolower(trim($email));

        if (mb_strlen($name) < 2 || mb_strlen($name) > 80) {
            throw new InvalidArgumentException('Name must be 2–80 characters.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address.');
        }
        if (!$this->isPasswordStrong($password)) {
            throw new InvalidArgumentException(
                'Password must be at least 8 chars, containing upper, lower, digit and symbol.'
            );
        }
        if ($this->findByEmail($email)) {
            throw new RuntimeException('That email is already registered.');
        }

        $id = $this->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'role'          => 'user',
            'status'        => 'active',
            'theme_pref'    => 'light',
        ]);

        activity('user.register', 'user', $id);
        return $id;
    }

    public function isPasswordStrong(string $pw): bool
    {
        return strlen($pw) >= 8
            && preg_match('/[A-Z]/', $pw)
            && preg_match('/[a-z]/', $pw)
            && preg_match('/\d/', $pw)
            && preg_match('/[^A-Za-z0-9]/', $pw);
    }

    /** Returns user row on success, null on bad creds, throws on suspended */
    public function attemptLogin(string $email, string $password): ?array
    {
        $email = strtolower(trim($email));
        
        // 1. Check lockout FIRST
        if ($this->isRateLimited($email)) {
            throw new RuntimeException('Too many login attempts. Please try again later.');
        }

        $user  = $this->findByEmail($email);
        if (!$user) {
            $this->logAttempt($email);
            return null;
        }
        if ($user['status'] === 'suspended') {
            throw new RuntimeException('This account is suspended. Contact admin.');
        }
        if (!password_verify($password, $user['password_hash'])) {
            $this->logAttempt($email);
            return null;
        }
        // Success — clear attempts
        $this->clearAttempts($email);
        $this->db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')
                 ->execute([$user['id']]);
        activity('user.login', 'user', (int)$user['id']);
        return $user;
    }

    public function isRateLimited(string $email): bool
    {
        // Fetch dynamic settings from DB
        $settingM = new Setting();
        $maxAttempts = (int)$settingM->get('login_max_attempts', '5');
        $lockoutMins = (int)$settingM->get('login_lockout_minutes', '15');

        $since = date('Y-m-d H:i:s', time() - $lockoutMins * 60);
        $stmt  = $this->db->prepare(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND attempted_at >= ?'
        );
        $stmt->execute([strtolower(trim($email)), client_ip(), $since]);
        return (int)$stmt->fetchColumn() >= $maxAttempts;
    }

    private function logAttempt(string $email): void
    {
        $this->db->prepare('INSERT INTO login_attempts (email, ip) VALUES (?, ?)')
                 ->execute([$email, client_ip()]);
    }

    private function clearAttempts(string $email): void
    {
        $this->db->prepare('DELETE FROM login_attempts WHERE email = ? AND ip = ?')
                 ->execute([$email, client_ip()]);
    }

    public function updateTheme(int $userId, string $theme): void
    {
        $theme = $theme === 'dark' ? 'dark' : 'light';
        $this->db->prepare('UPDATE users SET theme_pref = ? WHERE id = ?')
                 ->execute([$theme, $userId]);
    }

    /** Change password (called after OTP verification) */
    public function updatePassword(int $userId, string $newPassword): void
    {
        if (!$this->isPasswordStrong($newPassword)) {
            throw new InvalidArgumentException(
                'Password must be at least 8 chars, containing upper, lower, digit and symbol.'
            );
        }
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                 ->execute([$hash, $userId]);
        activity('user.password_change', 'user', $userId);
    }

    /** Update avatar path */
    public function updateAvatar(int $userId, string $avatarPath): void
    {
        $this->db->prepare('UPDATE users SET avatar_path = ? WHERE id = ?')
                 ->execute([$avatarPath, $userId]);
        activity('user.avatar_change', 'user', $userId);
    }
}
<?php
declare(strict_types=1);

/** HTML-escape */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Absolute URL for a path */
function url(string $path = '/'): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

/** Asset URL */
function asset(string $path): string
{
    return url('public/' . ltrim($path, '/'));
}

/** Old input helper */
function old(string $key, string $default = ''): string
{
    return e($_SESSION['_old'][$key] ?? $default);
}

/** Flash message setters/getters */
function flash(string $key, ?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['_flash'][$key] = $msg;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

/** Get client IP (works behind XAMPP locally) */
function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Format INR amount */
function inr(float $amount): string
{
    return '₹' . number_format($amount, 2);
}

/** ISO datetime now */
function now(): string
{
    return date('Y-m-d H:i:s');
}

/** Log activity */
function activity(string $action, ?string $targetType = null, ?int $targetId = null): void
{
    try {
        $stmt = Database::getInstance()->prepare(
            'INSERT INTO activity_logs (user_id, admin_id, action, target_type, target_id, ip, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $uid   = Auth::id();
        $aid   = ($uid && Auth::isAdmin()) ? $uid : null;
        $stmt->execute([
            $uid, $aid, $action, $targetType, $targetId,
            client_ip(), substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);
    } catch (Throwable $e) {
        // never break request due to logging
    }
}

/** 
 * Get the dynamic site name from the database.
 * Falls back to the config constant if the DB fails.
 */
function site_name(): string 
{
    static $name = null;
    if ($name === null) {
        try {
            $setting = new Setting();
            $dbName = $setting->get('site_name', '');
            $name = $dbName !== '' ? $dbName : APP_NAME;
        } catch (Throwable $e) {
            $name = APP_NAME;
        }
    }
    return $name;
}
<?php
/**
 * MoneyMate — Global Configuration
 * Change values here only. Never hardcode secrets elsewhere.
 */

declare(strict_types=1);

// ---------- Environment ----------
define('APP_ENV',   'development');         // 'development' | 'production'
define('APP_NAME',  'MoneyMate');
define('APP_URL',   'http://localhost/moneymate');   // no trailing slash
define('APP_DEBUG', APP_ENV === 'development');

// ---------- Timezone ----------
date_default_timezone_set('Asia/Kolkata');

// ---------- Database ----------
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'moneymate');
define('DB_USER', 'root');
define('DB_PASS', '');                     // XAMPP default = empty

// ---------- SMTP (used in Phase 4) ----------
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_SECURE',   'tls');            // 'tls' for 587, 'ssl' for 465
define('SMTP_USER',     'senthilkumaranpradesha@gmail.com');     // ← CHANGE IN PHASE 4
define('SMTP_PASS',     'tten oxuq fdmz hkrf');        // ← 16-char app password
define('SMTP_FROM',     'senthilkumaranpradesha@gmail.com');
define('SMTP_FROMNAME', 'MoneyMate');

// ---------- Security ----------
define('SESSION_NAME',          'moneymate_sid');
define('SESSION_LIFETIME',      60 * 120);          // 2 hours
define('CSRF_TOKEN_NAME',       '_csrf');
define('LOGIN_MAX_ATTEMPTS',    5);
define('LOGIN_LOCKOUT_MINUTES', 15);
define('OTP_EXPIRY_MINUTES',    10);

// ---------- Uploads ----------
define('UPLOAD_AVATAR_DIR', __DIR__ . '/../public/uploads/avatars');
define('UPLOAD_AVATAR_URL', APP_URL . '/public/uploads/avatars');
define('AVATAR_MAX_BYTES',  2 * 1024 * 1024);       // 2 MB
define('AVATAR_ALLOWED',    ['image/jpeg','image/png','image/webp']);

// ---------- Paths ----------
define('BASE_PATH',    dirname(__DIR__));
define('APP_PATH',     BASE_PATH . '/app');
define('VIEW_PATH',    APP_PATH  . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');

// ---------- Error handling ----------
if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
    ini_set('error_log', STORAGE_PATH . '/logs/php-errors.log');
}

// ---------- Session hardening (started here so all pages share it) ----------
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
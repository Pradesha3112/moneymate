<?php
/**
 * MoneyMate — PRODUCTION Configuration Template
 *
 * Copy this file to config.php on the production server and fill real values.
 * Keep APP_DEBUG = false, use a strong DB user, use HTTPS, set real SMTP.
 */

declare(strict_types=1);

// ---------- Environment ----------
define('APP_ENV',   'production');
define('APP_NAME',  'MoneyMate');
define('APP_URL',   'https://yourdomain.com');   // ← set real HTTPS URL
define('APP_DEBUG', false);

date_default_timezone_set('Asia/Kolkata');

// ---------- Database ----------
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'moneymate');
define('DB_USER', 'mm_app');                      // ← dedicated DB user, NOT root
define('DB_PASS', 'CHANGE_ME_STRONG_PASSWORD');

// ---------- SMTP ----------
define('SMTP_HOST',     'smtp.gmail.com');
define('SMTP_PORT',     587);
define('SMTP_SECURE',   'tls');
define('SMTP_USER',     'noreply@yourdomain.com');
define('SMTP_PASS',     'CHANGE_ME_APP_PASSWORD');
define('SMTP_FROM',     'noreply@yourdomain.com');
define('SMTP_FROMNAME', APP_NAME);

// ---------- Security ----------
define('SESSION_NAME',          'moneymate_sid');
define('SESSION_LIFETIME',      60 * 60);          // 1 hour in prod
define('CSRF_TOKEN_NAME',       '_csrf');
define('LOGIN_MAX_ATTEMPTS',    5);
define('LOGIN_LOCKOUT_MINUTES', 15);
define('OTP_EXPIRY_MINUTES',    10);

// ---------- Uploads ----------
define('UPLOAD_AVATAR_DIR', __DIR__ . '/../public/uploads/avatars');
define('UPLOAD_AVATAR_URL', APP_URL . '/public/uploads/avatars');
define('AVATAR_MAX_BYTES',  2 * 1024 * 1024);
define('AVATAR_ALLOWED',    ['image/jpeg','image/png','image/webp']);

// ---------- Paths ----------
define('BASE_PATH',    dirname(__DIR__));
define('APP_PATH',     BASE_PATH . '/app');
define('VIEW_PATH',    APP_PATH  . '/views');
define('STORAGE_PATH', BASE_PATH . '/storage');

// ---------- Error handling (silent + logged in prod) ----------
ini_set('display_errors', '0');
error_reporting(0);
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-errors.log');

// ---------- Session hardening ----------
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => true,       // ← must be HTTPS in prod
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}
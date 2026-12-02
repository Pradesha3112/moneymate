<?php
declare(strict_types=1);

/**
 * Global settings accessor.
 * Reads a `settings` row by key (cached per-request to avoid repeat queries).
 * Falls back to a provided default or constant.
 */
function site_setting(string $key, ?string $default = null): string
{
    static $cache = [];

    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    try {
        $stmt = Database::getInstance()->prepare(
            'SELECT `value` FROM settings WHERE `key` = ? LIMIT 1'
        );
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        if ($value !== false) {
            $cache[$key] = (string)$value;
            return $cache[$key];
        }
    } catch (Throwable $e) {
        // DB unavailable — fall through to default
    }

    $fallback = $default ?? match ($key) {
        'site_name'    => defined('APP_NAME') ? APP_NAME : 'MoneyMate',
        'site_tagline' => 'Track. Save. Share.',
        default        => '',
    };
    $cache[$key] = $fallback;
    return $fallback;
}
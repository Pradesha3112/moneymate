<?php
declare(strict_types=1);

final class Setting extends Model
{
    protected string $table = 'settings';

    public function get(string $key, string $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT `value` FROM settings WHERE `key` = ? LIMIT 1');
        $stmt->execute([$key]);
        $v = $stmt->fetchColumn();
        return $v === false ? $default : (string)$v;
    }

    public function set(string $key, string $value, ?int $byUserId = null): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO settings (`key`, `value`, updated_by) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_by = VALUES(updated_by)'
        );
        $stmt->execute([$key, $value, $byUserId]);
    }

    public static function renderTemplate(string $template, array $vars): string
    {
        $map = [
            '{amount}'   => $vars['amount']   ?? '', // Let it be empty if no amount
            '{category}' => $vars['category'] ?? 'General', // Fallback to "General" instead of empty
            '{date}'     => $vars['date']     ?? date('d M Y'),
            '{user}'     => $vars['user']     ?? '',
        ];
        return strtr($template, $map);
    }
}
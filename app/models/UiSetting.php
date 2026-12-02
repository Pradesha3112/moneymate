<?php
declare(strict_types=1);

final class UiSetting extends Model
{
    protected string $table = 'ui_settings';

       public function get(string $key, string|int|float|null $default = ''): string
    {
        $stmt = $this->db->prepare('SELECT setting_value FROM ui_settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $v = $stmt->fetchColumn();
        return $v === false ? (string)$default : (string)$v;
    }

    public function set(string $key, string $value): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ui_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $stmt->execute([$key, $value]);
    }
}
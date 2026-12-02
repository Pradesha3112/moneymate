<?php
declare(strict_types=1);

final class FormField extends Model
{
    protected string $table = 'form_fields';

    public function getForModule(string $module, bool $onlyActive = true): array
    {
        $sql = 'SELECT * FROM form_fields WHERE module = ?';
        if ($onlyActive) $sql .= ' AND is_active = 1';
        $sql .= ' ORDER BY display_order ASC, id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$module]);
        return $stmt->fetchAll();
    }
}
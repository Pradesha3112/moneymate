<?php
declare(strict_types=1);

final class Otp extends Model
{
    protected string $table = 'otp_codes';

    /**
     * Generate + store an OTP. Returns the plaintext 6-digit code (to email to user).
     * Invalidates any previous unused codes for same user+purpose.
     */
    public function issue(int $userId, string $purpose = 'change_pwd'): string
    {
        // Invalidate previous unused codes for this purpose
        $this->db->prepare(
            'UPDATE otp_codes SET used = 1 WHERE user_id = ? AND purpose = ? AND used = 0'
        )->execute([$userId, $purpose]);

        $code       = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash   = password_hash($code, PASSWORD_BCRYPT, ['cost' => 10]);
        $expiresAt  = date('Y-m-d H:i:s', time() + OTP_EXPIRY_MINUTES * 60);

        $this->insert([
            'user_id'    => $userId,
            'purpose'    => $purpose,
            'code_hash'  => $codeHash,
            'expires_at' => $expiresAt,
        ]);

        return $code;
    }

    /**
     * Verify a submitted OTP.
     * Returns true and marks used on success; false otherwise.
     */
    public function verify(int $userId, string $code, string $purpose = 'change_pwd'): bool
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM otp_codes
             WHERE user_id = ? AND purpose = ? AND used = 0 AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([$userId, $purpose]);
        $row = $stmt->fetch();
        if (!$row) return false;
        if (!password_verify($code, $row['code_hash'])) return false;

        $this->db->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?')
                 ->execute([$row['id']]);
        return true;
    }

    /** Used for cooldown: was an OTP issued within last N seconds? */
    public function recentlyIssued(int $userId, string $purpose, int $seconds = 60): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM otp_codes
             WHERE user_id = ? AND purpose = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)'
        );
        $stmt->execute([$userId, $purpose, $seconds]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
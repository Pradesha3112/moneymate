<?php
declare(strict_types=1);

/**
 * Mailer wrapper — uses the 3 PHPMailer files pasted in app/core/phpmailer/.
 * No Composer required.
 */

require_once APP_PATH . '/core/phpmailer/Exception.php';
require_once APP_PATH . '/core/phpmailer/PHPMailer.php';
require_once APP_PATH . '/core/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

final class Mailer
{
    /**
     * Send an HTML email. Returns true on success.
     * Throws RuntimeException on failure (message included).
     */
    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $plainBody = ''): bool
    {
        $mail = new PHPMailer(true);

        try {
            // SMTP transport
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = str_replace(' ', '', SMTP_PASS);
            $mail->SMTPSecure = SMTP_SECURE;      // 'tls' or 'ssl'
            $mail->Port       = SMTP_PORT;
            $mail->CharSet    = 'UTF-8';
            $mail->Timeout    = 15;

            // TLS tuning (helps some hosts)
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ],
            ];

            // From / To
            $mail->setFrom(SMTP_FROM, SMTP_FROMNAME);
            $mail->addAddress($toEmail, $toName);
            $mail->addReplyTo(SMTP_FROM, SMTP_FROMNAME);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $plainBody !== '' ? $plainBody : strip_tags(str_replace(['<br>', '<br/>', '</p>'], "\n", $htmlBody));

            $mail->send();
            return true;
        } catch (PHPMailerException $e) {
            // Log to storage for debugging (never expose SMTP details to user)
            $log = STORAGE_PATH . '/logs/mail-errors.log';
            @file_put_contents(
                $log,
                '[' . now() . '] To: ' . $toEmail . ' | Error: ' . $mail->ErrorInfo . PHP_EOL,
                FILE_APPEND
            );
            throw new RuntimeException('Email could not be sent. Please try again later.');
        }
    }

    /** HTML template for OTP email */
    public static function otpEmailHtml(string $name, string $code, int $expiryMinutes): string
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        $siteName = e($siteName);
        return <<<HTML
<!doctype html>
<html><body style="margin:0;padding:0;background:#f3f5f9;font-family:system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;color:#0f172a">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px">
    <tr><td align="center">
      <table role="presentation" width="100%" style="max-width:480px;background:#ffffff;border-radius:14px;box-shadow:0 4px 20px rgba(15,23,42,0.08);padding:32px 28px">
        <tr><td align="center" style="padding-bottom:18px">
          <div style="display:inline-block;background:#4f46e5;color:#fff;font-weight:700;padding:8px 14px;border-radius:10px;font-size:15px">{$siteName}</div>
        </td></tr>
        <tr><td>
          <h1 style="margin:0 0 8px;font-size:20px">Hi {$safeName},</h1>
          <p style="margin:0 0 18px;color:#5a6478;font-size:14px">Use this code to change your password. It expires in {$expiryMinutes} minutes.</p>
        </td></tr>
        <tr><td align="center" style="padding:8px 0 20px">
          <div style="display:inline-block;background:#f3f5f9;border:1px solid #e2e8f0;border-radius:12px;padding:18px 28px;font-size:32px;font-weight:800;letter-spacing:8px;color:#4f46e5">{$code}</div>
        </td></tr>
        <tr><td>
          <p style="margin:0 0 8px;color:#5a6478;font-size:13px">If you didn't request this, you can safely ignore this email. Your password will not change.</p>
          <p style="margin:16px 0 0;color:#93a1b8;font-size:12px">— The {$siteName} team</p>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body></html>
HTML;
    }
}
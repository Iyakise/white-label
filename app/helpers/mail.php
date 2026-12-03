<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Mailer {

    /**
     * Load the PHPMailer library on demand, only when a mail is actually
     * about to be sent. Previously these files were require_once'd at the
     * top of this helper, which runs on EVERY page load regardless of
     * whether mail is even enabled — and if the PHPMailer folder was
     * missing, or its name's case didn't match exactly (a difference that
     * is invisible on Windows/WAMP but fatal on case-sensitive Linux
     * hosting), the entire site would crash on every single request.
     *
     * @return bool True if PHPMailer is available and ready to use.
     */
    private static function loadPHPMailer(): bool {
        static $loaded = null;
        if ($loaded !== null) return $loaded;

        if (class_exists(PHPMailer::class)) {
            return $loaded = true;
        }

        $base = BASE_PATH . '/PHPMailer/src/';
        $files = ['Exception.php', 'PHPMailer.php', 'SMTP.php'];

        foreach ($files as $file) {
            if (!is_file($base . $file)) {
                error_log(
                    "Mailer error: PHPMailer file not found at {$base}{$file}. " .
                    "Check that the PHPMailer folder was uploaded and that its " .
                    "name's capitalization matches exactly (this is case-sensitive " .
                    "on most live servers, even though it isn't on Windows)."
                );
                return $loaded = false;
            }
        }

        foreach ($files as $file) {
            require_once $base . $file;
        }

        return $loaded = true;
    }

    private static function getSettings(): array {
        static $settings = null;
        if ($settings === null) {
            $db   = getDB();
            $rows = $db->query(
                "SELECT key_name, value FROM settings
                 WHERE key_name LIKE 'mail_%'"
            )->fetchAll();
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['key_name']] = $row['value'];
            }
        }
        return $settings;
    }

    public static function isEnabled(): bool {
        $s = self::getSettings();
        return ($s['mail_enabled'] ?? '0') === '1'
            && !empty($s['mail_host'])
            && !empty($s['mail_username'])
            && !empty($s['mail_password']);
    }

    public static function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainText = ''
    ): bool {

        if (!self::isEnabled()) return false;

        if (!self::loadPHPMailer()) {
            // PHPMailer isn't available on this server — log it and fail
            // quietly rather than taking down the whole request.
            return false;
        }

        $s = self::getSettings();

        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host        = $s['mail_host']       ?? 'smtp.gmail.com';
            $mail->SMTPAuth    = true;
            $mail->Username    = $s['mail_username']   ?? '';
            $mail->Password    = $s['mail_password']   ?? '';
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->SMTPSecure  = $s['mail_encryption'] === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port        = (int)($s['mail_port'] ?? 587);

            // From
            $mail->setFrom(
                $s['mail_from_email'] ?? $s['mail_username'],
                $s['mail_from_name']  ?? 'Nexora'
            );

            // To
            $mail->addAddress($toEmail, $toName);

            // Reply-to
            $mail->addReplyTo(
                $s['mail_from_email'] ?? $s['mail_username'],
                $s['mail_from_name']  ?? 'Nexora'
            );

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = self::wrapTemplate($subject, $htmlBody);
            $mail->AltBody = $plainText ?: strip_tags($htmlBody);

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log('Mailer error: ' . $mail->ErrorInfo);
            return false;
        }
    }

    public static function sendToAdmins(
        string $subject,
        string $htmlBody,
        string $plainText = ''
    ): void {
        if (!self::isEnabled()) return;

        $db    = getDB();
        $admins = $db->query(
            "SELECT name, email FROM users
             WHERE role IN ('admin','superadmin')
             AND is_active = 1
             AND email IS NOT NULL
             AND email != ''"
        )->fetchAll();

        foreach ($admins as $admin) {
            self::send($admin['email'], $admin['name'], $subject, $htmlBody, $plainText);
        }
    }

    private static function wrapTemplate(string $subject, string $body): string {
        $db       = getDB();
        $rows     = $db->query("SELECT key_name, value FROM settings")->fetchAll();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key_name']] = $row['value'];
        }

        $companyName = $settings['company_name'] ?? $settings['app_name'] ?? 'Nexora';
        $companyLogo = $settings['company_logo'] ?? '';
        $year        = date('Y');
        $logoHtml    = $companyLogo
            ? '<img src="'.APP_URL.'/uploads/logos/'.htmlspecialchars($companyLogo).'"
                    style="height:40px; max-width:180px; object-fit:contain" alt="'.htmlspecialchars($companyName).'">'
            : '<span style="font-size:1.3rem; font-weight:700; color:#4F46E5">'.htmlspecialchars($companyName).'</span>';

        return '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>'.htmlspecialchars($subject).'</title>
</head>
<body style="margin:0;padding:0;background:#F3F4F6;font-family:Segoe UI,system-ui,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#F3F4F6;padding:30px 0">
  <tr><td align="center">
    <table width="600" cellpadding="0" cellspacing="0"
           style="max-width:600px;width:100%;background:#fff;border-radius:12px;
                  overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.08)">

      <!-- Header -->
      <tr>
        <td style="background:#1E1B4B;padding:24px 32px;text-align:center">
          '.$logoHtml.'
        </td>
      </tr>

      <!-- Body -->
      <tr>
        <td style="padding:32px;color:#111827;font-size:15px;line-height:1.7">
          '.$body.'
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#F9FAFB;padding:20px 32px;text-align:center;
                    font-size:12px;color:#9CA3AF;border-top:1px solid #E5E7EB">
          &copy; '.$year.' '.htmlspecialchars($companyName).'. All rights reserved.<br>
          This email was sent automatically — please do not reply directly.
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>';
    }
}

// ─── Convenience functions ───────────────────────────────────────────────────

function sendMail(string $toEmail, string $toName, string $subject, string $body): bool {
    return Mailer::send($toEmail, $toName, $subject, $body);
}

function sendMailToAdmins(string $subject, string $body): void {
    Mailer::sendToAdmins($subject, $body);
}
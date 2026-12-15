<?php
/**
 * Sends account status notifications through the configured Gmail SMTP account.
 */

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function tas_send_account_notification(array $recipient, string $action): void
{
    if (!in_array($action, ['banned', 'deleted'], true)) {
        throw new InvalidArgumentException('Unsupported account notification action.');
    }

    $config = require dirname(__DIR__) . '/config/mail.php';
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('PHPMailer is not installed. Run composer install.');
    }
    require_once $autoload;

    if (
        $config['username'] === 'your-gmail@gmail.com'
        || $config['password'] === 'your-16-character-app-password'
    ) {
        throw new RuntimeException('Gmail SMTP credentials are not configured.');
    }

    $fullName = trim((string) ($recipient['first_name'] ?? '') . ' ' . (string) ($recipient['last_name'] ?? ''));
    $timestamp = date('F j, Y \a\t g:i A T');
    $supportEmail = (string) $config['support_email'];
    $safeName = htmlspecialchars($fullName !== '' ? $fullName : 'there', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeSupportEmail = htmlspecialchars($supportEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $actionLabel = ucfirst($action);

    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $config['host'];
    $mailer->SMTPAuth = true;
    $mailer->Username = $config['username'];
    $mailer->Password = str_replace(' ', '', trim($config['password']));
    $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mailer->Port = $config['port'];
    $mailer->CharSet = 'UTF-8';
    $mailer->setFrom($config['username'], $config['from_name']);
    $mailer->addAddress((string) $recipient['email'], $fullName);
    $mailer->addReplyTo($supportEmail, 'TAS Support');
    $mailer->isHTML(true);
    $mailer->Subject = 'Your TAS account has been ' . strtolower($actionLabel);

    $description = $action === 'banned'
        ? 'Your Teacher Attendance System account has been banned and you can no longer sign in.'
        : 'Your Teacher Attendance System account has been deleted. This action is permanent.';
    $safeDescription = htmlspecialchars($description, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $mailer->Body = '<!doctype html><html lang="en"><body style="margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#1e293b">'
        . '<div style="max-width:600px;margin:32px auto;padding:32px;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px">'
        . '<h1 style="margin:0 0 20px;font-size:22px;color:#0f172a">TAS account ' . strtolower($actionLabel) . '</h1>'
        . '<p>Hello ' . $safeName . ',</p><p>' . $safeDescription . '</p>'
        . '<p><strong>Effective:</strong> ' . htmlspecialchars($timestamp, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
        . '<p>If you have questions, contact TAS Support at <a href="mailto:' . $safeSupportEmail . '">' . $safeSupportEmail . '</a>.</p>'
        . '<p style="margin-top:28px;color:#64748b;font-size:13px">TAS Administration</p></div></body></html>';
    $mailer->AltBody = "Hello " . ($fullName !== '' ? $fullName : 'there') . ",\n\n"
        . $description . "\nEffective: " . $timestamp . "\n"
        . 'Support: ' . $supportEmail;
    $mailer->send();
}

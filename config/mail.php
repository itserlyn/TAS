<?php
/**
 * Gmail SMTP settings. Set the credentials in the server environment.
 */

if (!defined('GMAIL_USERNAME')) {
    $gmailUsername = getenv('GMAIL_USERNAME');
    define('GMAIL_USERNAME', $gmailUsername !== false && $gmailUsername !== '' ? $gmailUsername : 'your-gmail@gmail.com');
}

if (!defined('GMAIL_APP_PASSWORD')) {
    $gmailAppPassword = getenv('GMAIL_APP_PASSWORD');
    define('GMAIL_APP_PASSWORD', $gmailAppPassword !== false && $gmailAppPassword !== '' ? $gmailAppPassword : 'your-16-character-app-password');
}

return [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    'username' => GMAIL_USERNAME,
    'password' => GMAIL_APP_PASSWORD,
    'from_name' => 'TAS Administration',
    'support_email' => getenv('TAS_SUPPORT_EMAIL') ?: 'support@example.com',
];

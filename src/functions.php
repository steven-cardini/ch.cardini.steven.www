<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function render(string $template, array $variables): void
{
    extract($variables);
    require dirname(__DIR__) . "/templates/$template.php";
}

function start_session(): void
{
    session_start([
        'cookie_httponly' => true,
        'cookie_secure' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
    ]);
}

// Same settings as family-wishlist; keys: config/config.private.example.php.
function smtp_mailer(array $smtp): PHPMailer
{
    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $smtp['host'];
    $mailer->Port = (int) $smtp['port'];
    $mailer->SMTPSecure = $smtp['encryption'];
    $mailer->SMTPAutoTLS = false;
    $mailer->SMTPAuth = $smtp['username'] !== '';
    $mailer->Username = $smtp['username'];
    $mailer->Password = $smtp['password'];
    $mailer->Timeout = 15;
    $mailer->CharSet = PHPMailer::CHARSET_UTF8;
    $mailer->setFrom($smtp['from_email']);
    return $mailer;
}

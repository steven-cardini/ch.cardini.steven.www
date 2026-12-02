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

/** @return array{commit: string, date: string} written by the deploy job (.github/workflows/ci.yml); "dev" and now without it */
function version(string $file): array
{
    return is_file($file)
        ? json_decode((string) file_get_contents($file), true, flags: JSON_THROW_ON_ERROR)
        : ['commit' => 'dev', 'date' => date('Y-m-d H:i')];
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

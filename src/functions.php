<?php

declare(strict_types=1);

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

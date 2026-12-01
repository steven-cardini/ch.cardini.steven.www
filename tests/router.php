<?php

declare(strict_types=1);

// Rewrite rules of /.htaccess for the PHP built-in server (tests only).

$rules = [
    '#^.*/?(de|en)/?$#' => ['pages/public/public-index.php', ['lang']],
    '#^.*/?admin/([a-z-]+)/([a-z0-9]+)/?$#' => ['pages/admin/admin-index.php', ['action', 'id']],
    '#^.*/?admin/([a-z-]+)/?$#' => ['pages/admin/admin-index.php', ['action']],
    '#^.*/?admin/?$#' => ['pages/admin/admin-index.php', null],
];

$path = ltrim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

foreach ($rules as $pattern => [$script, $params]) {
    if (preg_match($pattern, $path, $matches) !== 1) {
        continue;
    }
    if ($params !== null) {
        $_GET = array_combine($params, array_slice($matches, 1));
    }
    $file = dirname(__DIR__) . "/$script";
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = "/$script";
    $_SERVER['SCRIPT_FILENAME'] = $file;
    chdir(dirname($file));
    require $file;
    return true;
}

if (!file_exists(dirname(__DIR__) . "/$path")) {
    http_response_code(404);
    return true;
}

return false;

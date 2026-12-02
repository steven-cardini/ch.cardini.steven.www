<?php

declare(strict_types=1);

// PHP built-in server: like public/.htaccess, serve existing files from public/, everything else via public/index.php.

$public = dirname(__DIR__) . '/public';
$file = realpath($public . rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)));
if ($file !== false && str_starts_with($file, "$public/") && is_file($file)) {
    return false;
}

require "$public/index.php";

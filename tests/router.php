<?php

declare(strict_types=1);

// PHP built-in server: like Apache with public/.htaccess, serve existing files and folders with an index.html from public/, everything else via public/index.php.

$public = dirname(__DIR__) . '/public';
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = realpath($public . $path);
if ($file !== false && str_starts_with($file, "$public/") && (is_file($file) || is_file("$file/index.html"))) {
    if (is_dir($file) && !str_ends_with($path, '/')) {
        header("Location: $path/", true, 301);
        return true;
    }
    return false;
}

require "$public/index.php";

<?php

declare(strict_types=1);

use ReCaptcha\ReCaptcha;

$root = dirname(__DIR__);
require "$root/vendor/autoload.php";
$config = require "$root/config/config.php";

$method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
$path = (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$photos = null;

if ($method === 'GET' && $path === '/') {
    header('Location: /' . I18n::detect(), true, 302);
} elseif ($method === 'GET' && preg_match('#^/(en|de)$#', $path, $match) === 1) {
    render('public', [
        'i18n' => new I18n($match[1]),
        'albums' => (new Albums($config['data_dir']))->all(),
        'recaptchaSiteKey' => $config['recaptcha_site_key'],
    ]);
} elseif ($method === 'POST' && $path === '/api/contact') {
    $i18n = new I18n(I18n::detect($_POST['lang'] ?? null));
    $form = new ContactForm($config, $i18n, new ReCaptcha($config['recaptcha_secret']), mail(...));
    header('Content-Type: text/plain; charset=UTF-8');
    echo $form->submit($_POST, $_SERVER['REMOTE_ADDR']);
} elseif ($method === 'GET' && preg_match('#^/api/albums/([0-9a-f]+)$#', $path, $match) === 1
    && ($photos = (new Albums($config['data_dir']))->photos($match[1], I18n::detect($_GET['lang'] ?? null))) !== null
) {
    header('Content-Type: application/json');
    echo json_encode($photos, JSON_THROW_ON_ERROR);
} else {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Not found';
}

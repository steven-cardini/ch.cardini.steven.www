<?php

declare(strict_types=1);

// Secrets and personal data: config.private.php (see config.private.example.php).
return [
    'base_url' => 'https://steven.cardini.ch',
    // Name => URL; the lower-case name is the Font Awesome icon.
    'profiles' => [
        'LinkedIn' => 'https://www.linkedin.com/in/steven-cardini',
        'Xing' => 'https://www.xing.com/profile/Steven_Cardini',
        'GitHub' => 'https://github.com/steven-cardini/',
    ],
    'data_dir' => getenv('DATA_DIR') ?: dirname(__DIR__) . '/data',
    'version_file' => getenv('VERSION_FILE') ?: dirname(__DIR__) . '/version.json',
] + require __DIR__ . '/config.private.php';

<?php

declare(strict_types=1);

// Copy to config.private.php and fill in the real values.
return [
    'contact_email' => 'mail@example.com',
    // Mailbox used for sending, same as in family-wishlist.
    'smtp' => [
        'host' => 'mail.example.com',
        'port' => 587,
        'encryption' => 'tls', // 'tls' (STARTTLS, port 587), 'ssl' (port 465) or '' (none, local tests only)
        'username' => 'noreply@example.com',
        'password' => '',
        'from_email' => 'noreply@example.com',
    ],
];

<?php
declare(strict_types=1);

return [
    'app_name' => 'OSINT Toolkit',
    'app_env' => 'production',
    'app_debug' => false,
    'timezone' => 'Asia/Jakarta',
    'database' => [
        'host' => 'localhost',
        'name' => 'osint_toolkit',
        'username' => 'db_user',
        'password' => 'change_this_password',
        'charset' => 'utf8mb4',
    ],
    'history_enabled' => true,
    // Get a free API key from https://auth.abuse.ch/ and keep it private.
    'urlhaus_auth_key' => '',
];

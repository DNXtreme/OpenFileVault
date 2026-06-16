<?php

declare(strict_types=1);

$appKey = getenv('OV_APP_KEY');
if (empty($appKey) || $appKey === 'a9f8e7d6c5b4a3f2e1d0c9b8a7f6e5d4c3b2a1f0e9d8c7b6a5f4e3d2c1b0a9f8') {
    throw new \RuntimeException('Set the OV_APP_KEY environment variable. Run: openssl rand -hex 32');
}

return [
    'app_name'    => 'OpenFileVault',
    'app_url'     => 'http://localhost:8080',
    'app_key'     => $appKey,
    'debug'       => false,

    'database' => [
        'path' => ROOT_PATH . '/storage/database.sqlite',
    ],

    'upload' => [
        'max_size'           => 104857600,
        'allowed_mimes'      => [
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf',
            'text/plain', 'text/css', 'text/javascript',
            'application/zip', 'application/x-rar-compressed',
            'application/x-7z-compressed',
            'video/mp4', 'video/webm',
            'audio/mpeg', 'audio/wav',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ],
        'allowed_extensions' => [
            'jpg', 'jpeg', 'png', 'gif', 'webp',
            'pdf', 'txt', 'css', 'js',
            'zip', 'rar', '7z',
            'mp4', 'webm', 'mp3', 'wav',
            'doc', 'docx', 'xls', 'xlsx',
        ],
        'directory' => ROOT_PATH . '/uploads',
    ],

    'session' => [
        'lifetime' => 7200,
        'name'     => 'ov_session',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly'  => true,
        'samesite' => 'Lax',
    ],

    'rate_limit' => [
        'login'    => ['attempts' => 5,    'window' => 900],
        'upload'   => ['attempts' => 30,   'window' => 3600],
        'register' => ['attempts' => 3,    'window' => 3600],
        'share'    => ['attempts' => 20,   'window' => 3600],
    ],

    'password' => [
        'min_length' => 8,
        'hash_algo'  => PASSWORD_BCRYPT,
        'hash_cost'  => 12,
    ],

    'share' => [
        'token_length'   => 32,
        'max_expiry_days' => 30,
    ],

    'security' => [
        'csrf_token_name' => '_csrf',
        'csrf_token_length' => 32,
        'max_login_attempts' => 5,
        'lockout_duration' => 900,
        'content_security_policy' => "default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; img-src 'self' data:",
    ],
];

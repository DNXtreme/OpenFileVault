<?php

return [
    'app_name' => 'OpenFileVault',
    'app_url' => 'http://localhost:8080',
    'app_key' => 'dev-key-not-for-production-use-change-me-1234567890abcdef',
    'debug' => true,
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'openfilevault',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'upload' => [
        'max_size' => 104857600,
        'allowed_types' => ['image/jpeg','image/png','image/gif','image/webp','application/pdf','text/plain','application/zip','application/octet-stream'],
        'allowed_extensions' => ['jpg','jpeg','png','gif','webp','pdf','txt','zip'],
        'directory' => __DIR__ . '/../uploads',
    ],
    'session' => [
        'lifetime' => 7200,
        'name' => 'ov_session',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ],
    'rate_limit' => [
        'login' => [5, 900],
        'upload' => [20, 3600],
        'register' => [3, 3600],
    ],
    'password' => [
        'min_length' => 8,
        'hash_algo' => PASSWORD_BCRYPT,
        'hash_cost' => 12,
    ],
    'share' => [
        'token_length' => 32,
        'max_expiry_days' => 30,
    ],
];

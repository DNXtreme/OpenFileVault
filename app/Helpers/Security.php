<?php

declare(strict_types=1);

namespace App\Helpers;

class Security
{
    public static function applyHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');

        $config = require CONFIG_PATH . '/config.php';
        if (!empty($config['security']['content_security_policy'])) {
            header("Content-Security-Policy: " . $config['security']['content_security_policy']);
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }
    }

    public static function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function timingSafeEqual(string $a, string $b): bool
    {
        if (strlen($a) !== strlen($b)) {
            return false;
        }

        $result = 0;
        for ($i = 0; $i < strlen($a); $i++) {
            $result |= ord($a[$i]) ^ ord($b[$i]);
        }
        return $result === 0;
    }

    public static function getIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public static function sanitize(string $value): string
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    public static function sanitizeEmail(string $email): string
    {
        $sanitized = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        return $sanitized !== false ? $sanitized : '';
    }

    public static function sanitizeInt(mixed $value): int
    {
        $sanitized = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
        return $sanitized !== false ? (int) $sanitized : 0;
    }

    public static function sanitizeFilename(string $name): string
    {
        $name = basename($name);
        $name = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
        $name = preg_replace('/_{2,}/', '_', $name);
        $name = ltrim($name, '.');
        $name = rtrim($name, '.');
        return $name !== '' ? $name : 'unnamed';
    }

    public static function constantTimeCompare(string $expected, string $given): bool
    {
        if (function_exists('hash_equals')) {
            return hash_equals($expected, $given);
        }
        return self::timingSafeEqual($expected, $given);
    }
}

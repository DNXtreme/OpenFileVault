<?php

declare(strict_types=1);

namespace App\Helpers;

class Middleware
{
    private static function safeRedirect(string $url): void
    {
        $parsed = parse_url($url);
        if (isset($parsed['host']) || isset($parsed['scheme'])) {
            $url = '/';
        }
        View::redirect($url);
    }

    public static function auth(): bool
    {
        if (!Auth::check()) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' ||
                str_starts_with($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
                View::json(['error' => 'Authentication required'], 401);
                return false;
            }
            Session::flash('error', 'You must be logged in to access that page.');
            View::redirect('/login');
            return false;
        }
        return true;
    }

    public static function guest(): bool
    {
        if (Auth::check()) {
            View::redirect('/dashboard');
            return false;
        }
        return true;
    }

    public static function csrf(): bool
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !CSRF::verify()) {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                       $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

            if ($isAjax) {
                View::json(['error' => 'Invalid or missing CSRF token'], 403);
            } else {
                Session::flash('error', 'Invalid security token. Please try again.');
                self::safeRedirect($_SERVER['HTTP_REFERER'] ?? '/');
            }
            return false;
        }
        return true;
    }

    public static function throttle(string $action): bool
    {
        static $config = null;
        if ($config === null) {
            $config = require CONFIG_PATH . '/config.php';
        }
        $limit = $config['rate_limit'][$action] ?? ['attempts' => 60, 'window' => 60];
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        if (!RateLimiter::attempt($ip, $action, $limit['attempts'], $limit['window'])) {
            $retryAfter = RateLimiter::getRetryAfter($ip, $action, $limit['window']);
            header('Retry-After: ' . $retryAfter);

            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                       $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

            if ($isAjax) {
                View::json(['error' => 'Too many requests. Try again later.'], 429);
            } else {
                Session::flash('error', 'Too many requests. Please wait a moment and try again.');
                self::safeRedirect($_SERVER['HTTP_REFERER'] ?? '/');
            }
            return false;
        }
        return true;
    }
}

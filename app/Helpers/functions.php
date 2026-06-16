<?php

declare(strict_types=1);

use App\Helpers\Security;

function e(string $value): string
{
    return Security::sanitize($value);
}

function url(string $path = ''): string
{
    $config = require CONFIG_PATH . '/config.php';
    return rtrim($config['app_url'], '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function csrf_field(): string
{
    return \App\Helpers\CSRF::field();
}

function csrf_token(): string
{
    return \App\Helpers\CSRF::token();
}

function csrf_meta(): string
{
    return \App\Helpers\CSRF::metaTag();
}

function auth_check(): bool
{
    return \App\Helpers\Auth::check();
}

function auth_user(): ?array
{
    return \App\Helpers\Auth::user();
}

function auth_id(): ?int
{
    return \App\Helpers\Auth::id();
}

function flash(string $key, mixed $default = null): mixed
{
    return \App\Helpers\Session::getFlash($key, $default);
}

function old(string $key, mixed $default = null): string
{
    $value = \App\Helpers\Session::get('_old_' . $key, $_POST[$key] ?? $default);
    if (is_array($value)) {
        return '';
    }
    return $value !== null ? (string) $value : '';
}

function format_size(int $bytes): string
{
    return \App\Helpers\Upload::formatSize($bytes);
}

function time_ago(string $datetime): string
{
    $now = new \DateTime();
    $past = new \DateTime($datetime);
    $diff = $now->diff($past);

    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}

function truncate(string $text, int $length = 50): string
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '...';
}

function icon(string $name, string $class = ''): string
{
    $path = __DIR__ . '/../../assets/images/icon-' . $name . '.svg';
    $classAttr = $class ? ' class="icon ' . Security::sanitize($class) . '"' : ' class="icon"';
    if (file_exists($path)) {
        $svg = file_get_contents($path);
        $svg = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $svg);
        $svg = str_replace('<svg', '<svg' . $classAttr, $svg);
        return $svg;
    }
    return '';
}

function file_icon(string $mime): string
{
    if (str_starts_with($mime, 'image/')) return icon('grid');
    if (str_starts_with($mime, 'video/')) return icon('layers');
    if (str_starts_with($mime, 'audio/')) return icon('bell');
    if ($mime === 'application/pdf') return icon('file');
    if (str_contains($mime, 'zip') || str_contains($mime, 'rar') || str_contains($mime, '7z')) return icon('layers');
    if (str_contains($mime, 'word') || str_contains($mime, 'document')) return icon('file');
    if (str_contains($mime, 'excel') || str_contains($mime, 'sheet')) return icon('credit-card');
    return icon('file');
}

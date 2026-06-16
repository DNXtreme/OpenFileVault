<?php

declare(strict_types=1);

namespace App\Helpers;

class CSRF
{
    public static function token(): string
    {
        if (!self::hasToken()) {
            Session::set('_csrf', Security::generateToken());
        }
        return Session::get('_csrf');
    }

    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="_csrf" value="' . Security::sanitize($token) . '">';
    }

    public static function metaTag(): string
    {
        $token = self::token();
        return '<meta name="csrf-token" content="' . Security::sanitize($token) . '">';
    }

    public static function verify(?string $token = null): bool
    {
        $token = $token ?? ($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $stored = Session::get('_csrf');

        if (empty($token) || empty($stored)) {
            return false;
        }

        return Security::constantTimeCompare($stored, $token);
    }

    public static function hasToken(): bool
    {
        return Session::has('_csrf');
    }
}

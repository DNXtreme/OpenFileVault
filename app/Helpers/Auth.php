<?php

declare(strict_types=1);

namespace App\Helpers;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new \App\Models\User();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            password_verify($password, '$2y$12$invalidhash');
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        Session::regenerate();
        Session::set('user_id', (int)$user['id']);
        Session::set('username', $user['username']);
        Session::set('role', $user['role'] ?? 'user');

        return true;
    }

    public static function register(array $data): ?int
    {
        $config = require CONFIG_PATH . '/config.php';

        if (strlen($data['password']) < $config['password']['min_length']) {
            return null;
        }

        $userModel = new \App\Models\User();

        if ($userModel->findByEmail($data['email'])) {
            return null;
        }

        if ($userModel->findByUsername($data['username'])) {
            return null;
        }

        $hash = password_hash(
            $data['password'],
            $config['password']['hash_algo'],
            ['cost' => $config['password']['hash_cost']]
        );

        if ($hash === false) {
            return null;
        }

        return $userModel->create([
            'username'      => $data['username'],
            'email'         => $data['email'],
            'password_hash' => $hash,
        ]);
    }

    public static function logout(): void
    {
        Session::destroy();
    }

    public static function check(): bool
    {
        return Session::has('user_id');
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        static $cached = null;
        if ($cached !== null && $cached['id'] === Session::get('user_id')) {
            return $cached;
        }

        $userModel = new \App\Models\User();
        $cached = $userModel->findById((int)Session::get('user_id'));
        return $cached;
    }

    public static function id(): ?int
    {
        return self::check() ? (int)Session::get('user_id') : null;
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            Session::flash('error', 'You must be logged in to access that page.');
            View::redirect('/login');
        }
    }
}

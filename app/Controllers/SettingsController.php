<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\CSRF;
use App\Helpers\Middleware;
use App\Helpers\Security;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\User;

class SettingsController
{
    public function index(): void
    {
        if (!Middleware::auth()) return;

        $userId = Auth::id();
        $userModel = new User();
        $user = $userModel->findById($userId);
        $storage = $userModel->getStorageUsage($userId);

        View::render('files/settings', [
            'title'   => 'Settings',
            'user'    => $user,
            'storage' => $storage,
        ]);
    }

    public function updateProfile(): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/settings');
            return;
        }

        if (!Middleware::csrf()) return;

        $userId = Auth::id();
        $userModel = new User();

        $username = Security::sanitize($_POST['username'] ?? '');
        $email = Security::sanitizeEmail($_POST['email'] ?? '');

        $errors = [];

        if (strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = 'Username may only contain letters, numbers, and underscores.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }

        if (empty($errors)) {
            $existing = $userModel->findByUsername($username);
            if ($existing && (int) $existing['id'] !== $userId) {
                $errors[] = 'Username is already taken.';
            }

            $existingEmail = $userModel->findByEmail($email);
            if ($existingEmail && (int) $existingEmail['id'] !== $userId) {
                $errors[] = 'Email address is already registered.';
            }
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            View::redirect('/settings');
            return;
        }

        $userModel->update($userId, [
            'username' => $username,
            'email'    => $email,
        ]);

        Session::set('username', $username);
        Session::flash('success', 'Profile updated.');
        View::redirect('/settings');
    }

    public function updatePassword(): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/settings');
            return;
        }

        if (!Middleware::csrf()) return;

        $userId = Auth::id();
        $userModel = new User();
        $user = $userModel->findById($userId);

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        $config = require CONFIG_PATH . '/config.php';

        if (!password_verify($currentPassword, $user['password_hash'])) {
            Session::flash('error', 'Current password is incorrect.');
            View::redirect('/settings');
            return;
        }

        if (strlen($newPassword) < $config['password']['min_length']) {
            Session::flash('error', 'New password must be at least ' . $config['password']['min_length'] . ' characters.');
            View::redirect('/settings');
            return;
        }

        if (!preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            Session::flash('error', 'New password must contain uppercase, lowercase, and a number.');
            View::redirect('/settings');
            return;
        }

        if ($newPassword !== $confirm) {
            Session::flash('error', 'New passwords do not match.');
            View::redirect('/settings');
            return;
        }

        $userModel->update($userId, [
            'password_hash' => password_hash(
                $newPassword,
                $config['password']['hash_algo'],
                ['cost' => $config['password']['hash_cost']]
            ),
        ]);

        Session::flash('success', 'Password updated.');
        View::redirect('/settings');
    }

    public function updateTheme(): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/settings');
            return;
        }

        if (!Middleware::csrf()) return;

        $theme = $_POST['theme'] ?? 'light';
        if (!in_array($theme, ['light', 'dark'], true)) {
            $theme = 'light';
        }

        $userId = Auth::id();
        $userModel = new User();
        $userModel->update($userId, ['theme' => $theme]);

        Session::set('theme', $theme);
        View::json(['success' => true, 'theme' => $theme]);
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\CSRF;
use App\Helpers\Middleware;
use App\Helpers\Security;
use App\Helpers\Session;
use App\Helpers\View;

class AuthController
{
    public function showLogin(): void
    {
        if (!Middleware::guest()) return;

        View::render('auth/login', [
            'title' => 'Sign In',
        ]);
    }

    public function login(): void
    {
        if (!Middleware::guest()) return;
        if (!Middleware::csrf()) return;
        if (!Middleware::throttle('login')) return;

        $email = Security::sanitizeEmail($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            Session::flash('error', 'Email and password are required.');
            View::redirect('/login');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Invalid email format.');
            View::redirect('/login');
            return;
        }

        if (Auth::attempt($email, $password)) {
            $auditModel = new \App\Models\Audit();
            $auditModel->log(Auth::id(), 'login', 'session');
            Session::flash('success', 'Welcome back.');
            View::redirect('/dashboard');
        } else {
            $auditModel = new \App\Models\Audit();
            $auditModel->log(null, 'login_failed', 'session', null, $email);
            Session::flash('error', 'Invalid email or password.');
            Session::set('_old_email', $email);
            View::redirect('/login');
        }
    }

    public function showRegister(): void
    {
        if (!Middleware::guest()) return;

        View::render('auth/register', [
            'title' => 'Create Account',
        ]);
    }

    public function register(): void
    {
        if (!Middleware::guest()) return;
        if (!Middleware::csrf()) return;
        if (!Middleware::throttle('register')) return;

        $username = Security::sanitize($_POST['username'] ?? '');
        $email = Security::sanitizeEmail($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if ($username === '' || strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = 'Username must be between 3 and 50 characters.';
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = 'Username may only contain letters, numbers, and underscores.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain uppercase, lowercase, and a number.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            Session::set('_old_username', $username);
            Session::set('_old_email', $email);
            View::redirect('/register');
            return;
        }

        $userId = Auth::register([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
        ]);

        if ($userId) {
            if ($userId === 1) {
                $db = \App\Helpers\Database::getInstance()->getConnection();
                $db->prepare('UPDATE users SET role = ?, is_verified = 1 WHERE id = ?')->execute(['admin', $userId]);
            }
            Auth::attempt($email, $password);
            $auditModel = new \App\Models\Audit();
            $auditModel->log($userId, 'register', 'user', $userId);
            Session::flash('success', 'Your account has been created.');
            View::redirect('/dashboard');
        } else {
            Session::flash('error', 'Registration failed. The email or username may already be in use.');
            View::redirect('/register');
        }
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/dashboard');
            return;
        }

        if (!CSRF::verify()) {
            Session::flash('error', 'Invalid security token.');
            View::redirect('/dashboard');
            return;
        }

        $auditModel = new \App\Models\Audit();
        $userId = Auth::id();
        if ($userId) {
            $auditModel->log($userId, 'logout', 'session');
        }
        Auth::logout();
        View::redirect('/login');
    }
}

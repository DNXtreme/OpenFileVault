<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;

class HomeController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['user_id'])) {
            View::redirect('/dashboard');
            return;
        }

        require TEMPLATE_PATH . '/layouts/home.php';
    }
}

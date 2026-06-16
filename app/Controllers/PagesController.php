<?php

declare(strict_types=1);

namespace App\Controllers;

class PagesController
{
    public function license(): void
    {
        $title = 'MIT License';
        require TEMPLATE_PATH . '/pages/license.php';
    }

    public function security(): void
    {
        $title = 'Security Policy';
        require TEMPLATE_PATH . '/pages/security.php';
    }
}

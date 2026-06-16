<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Middleware;
use App\Helpers\View;
use App\Models\File;
use App\Models\Share;
use App\Models\User;

class DashboardController
{
    public function index(): void
    {
        if (!Middleware::auth()) return;

        $userId = Auth::id();
        $userModel = new User();
        $fileModel = new File();
        $shareModel = new Share();

        $user = $userModel->findById($userId);
        $storage = $userModel->getStorageUsage($userId);
        $recentFiles = $fileModel->getUserFiles($userId, 8);
        $totalFiles = $fileModel->getUserFileCount($userId);
        $stats = $shareModel->getDownloadStats($userId);

        View::render('files/dashboard', [
            'title'          => 'Dashboard',
            'user'           => $user,
            'storage'        => $storage,
            'recentFiles'    => $recentFiles,
            'totalFiles'     => $totalFiles,
            'totalDownloads' => $stats['total_downloads'] ?? 0,
        ]);
    }
}

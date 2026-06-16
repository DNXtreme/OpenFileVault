<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\CSRF;
use App\Helpers\Middleware;
use App\Helpers\Security;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\File;
use App\Models\Share;

class ShareController
{
    public function create(int $fileId): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/dashboard');
            return;
        }

        if (!Middleware::csrf()) return;
        if (!Middleware::throttle('share')) return;

        $userId = Auth::id();
        $fileModel = new File();
        $file = $fileModel->findByIdWithOwnership($fileId, $userId);

        if (!$file) {
            Session::flash('error', 'File not found.');
            View::redirect('/files');
            return;
        }

        $shareModel = new Share();
        $downloadLimit = !empty($_POST['download_limit']) ? max(1, (int) $_POST['download_limit']) : null;
        $expiryDays = !empty($_POST['expiry_days']) ? min(max(1, (int) $_POST['expiry_days']), 30) : null;
        $shareId = $shareModel->create([
            'file_id'        => $fileId,
            'user_id'        => $userId,
            'password'       => $_POST['share_password'] ?? '',
            'expiry_days'    => $expiryDays,
            'download_limit' => $downloadLimit,
        ]);

        $share = $shareModel->findById($shareId);
        $shareUrl = url('/s/' . $share['token']);

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                   $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

        if ($isAjax) {
            View::json([
                'success' => true,
                'url'     => $shareUrl,
                'token'   => $share['token'],
            ]);
            return;
        }

        Session::flash('success', 'Share link created: ' . $shareUrl);
        View::redirect('/files');
    }

    public function delete(int $id): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/files');
            return;
        }

        if (!Middleware::csrf()) return;

        $userId = Auth::id();
        $shareModel = new Share();

        if ($shareModel->deactivate($id, $userId)) {
            Session::flash('success', 'Share link deactivated.');
        } else {
            Session::flash('error', 'Could not deactivate share link.');
        }

        View::redirect('/files');
    }

    public function download(string $token): void
    {
        $shareModel = new Share();
        $share = $shareModel->findByToken($token);

        if (!$share) {
            http_response_code(404);
            require TEMPLATE_PATH . '/errors/404.php';
            return;
        }

        if (!$shareModel->canDownload($share)) {
            http_response_code(403);
            require TEMPLATE_PATH . '/errors/403.php';
            return;
        }

        if ($share['password_hash'] !== null) {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                View::render('files/password', [
                    'title' => 'Password Required',
                    'token' => $token,
                ]);
                return;
            }

            $password = $_POST['password'] ?? '';

            if ($password === '') {
                Session::flash('error', 'Password is required.');
                View::render('files/password', [
                    'title' => 'Password Required',
                    'token' => $token,
                ]);
                return;
            }

            if (!$shareModel->verifyPassword($share, $password)) {
                Session::flash('error', 'Incorrect password.');
                View::render('files/password', [
                    'title' => 'Password Required',
                    'token' => $token,
                ]);
                return;
            }
        }

        $filePath = UPLOAD_PATH . '/' . $share['stored_name'];

        if (!file_exists($filePath)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        $shareModel->incrementDownload($share['id']);
        $shareModel->logDownload(
            $share['id'],
            Security::getIp(),
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        );

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $share['original_name']);
        $safeName = trim($safeName, '.');
        if ($safeName === '') {
            $safeName = 'download';
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . $share['file_size']);
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        readfile($filePath);
        exit;
    }

    public function list(int $fileId): void
    {
        if (!Middleware::auth()) return;

        $userId = Auth::id();
        $shareModel = new Share();
        $shares = $shareModel->getFileShares($fileId, $userId);

        $result = array_map(function ($share) {
            return [
                'id'             => (int) $share['id'],
                'url'            => url('/s/' . $share['token']),
                'has_password'   => $share['password_hash'] !== null,
                'expires_at'     => $share['expires_at'],
                'download_limit' => $share['download_limit'] !== null ? (int) $share['download_limit'] : null,
                'download_count' => (int) $share['download_count'],
                'is_active'      => (bool) $share['is_active'],
            ];
        }, $shares);

        View::json($result);
    }
}

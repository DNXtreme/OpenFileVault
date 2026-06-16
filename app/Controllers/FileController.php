<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\CSRF;
use App\Helpers\Middleware;
use App\Helpers\Security;
use App\Helpers\Session;
use App\Helpers\Upload;
use App\Helpers\View;
use App\Models\File;

class FileController
{
    public function index(): void
    {
        if (!Middleware::auth()) return;

        $userId = Auth::id();
        $fileModel = new File();

        $search = $_GET['search'] ?? '';
        $page = max(1, Security::sanitizeInt($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $files = $fileModel->getUserFiles($userId, $perPage, $offset, $search);
        $totalFiles = $fileModel->getUserFileCount($userId, $search);
        $totalPages = max(1, (int) ceil($totalFiles / $perPage));

        View::render('files/index', [
            'title'       => 'My Files',
            'files'       => $files,
            'search'      => $search,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'totalFiles'  => $totalFiles,
        ]);
    }

    public function upload(): void
    {
        if (!Middleware::auth()) return;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            View::redirect('/dashboard');
            return;
        }

        if (!Middleware::csrf()) return;
        if (!Middleware::throttle('upload')) return;

        $userId = Auth::id();
        $config = require CONFIG_PATH . '/config.php';

        if (empty($_FILES['files'])) {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                       $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
            if ($isAjax) {
                View::json(['success' => false, 'error' => 'No files provided.'], 400);
            } else {
                Session::flash('error', 'No files provided.');
                View::redirect('/dashboard');
            }
            return;
        }

        $fileModel = new File();
        $uploaded = [];
        $errors = [];

        $files = $_FILES['files'];
        $count = is_array($files['name']) ? count($files['name']) : 1;

        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $result = Upload::process($file, $config['upload']);

            if ($result) {
                $existingFile = $fileModel->findByHash($result['file_hash']);

                if ($existingFile) {
                    $uploaded[] = [
                        'id'   => $existingFile['id'],
                        'name' => $existingFile['original_name'],
                        'size' => (int) $existingFile['file_size'],
                    ];
                } else {
                    $fileId = $fileModel->create([
                        'user_id'       => $userId,
                        'original_name' => $result['original_name'],
                        'stored_name'   => $result['stored_name'],
                        'mime_type'     => $result['mime_type'],
                        'file_size'     => $result['file_size'],
                        'file_hash'     => $result['file_hash'],
                    ]);

                    $uploaded[] = [
                        'id'   => $fileId,
                        'name' => $result['original_name'],
                        'size' => $result['file_size'],
                    ];
                }
            } else {
                $errors[] = $file['name'] . ': ' . implode(' ', Upload::getErrors());
            }
        }

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
                   $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

        if ($isAjax) {
            View::json([
                'success'  => true,
                'uploaded' => $uploaded,
                'errors'   => $errors,
            ]);
            return;
        }

        if (!empty($uploaded)) {
            Session::flash('success', count($uploaded) . ' file(s) uploaded.');
        }
        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
        }

        View::redirect('/dashboard');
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
        $fileModel = new File();

        if ($fileModel->delete($id, $userId)) {
            Session::flash('success', 'File deleted.');
        } else {
            Session::flash('error', 'Could not delete file.');
        }

        View::redirect('/files');
    }

    public function download(int $id): void
    {
        if (!Middleware::auth()) return;

        $userId = Auth::id();
        $fileModel = new File();
        $file = $fileModel->findByIdWithOwnership($id, $userId);

        if (!$file) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }

        $path = UPLOAD_PATH . '/' . $file['stored_name'];

        if (!file_exists($path)) {
            http_response_code(404);
            echo 'File not found on disk.';
            return;
        }

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['original_name']);
        $safeName = str_replace(["\r", "\n"], '_', $safeName);
        $safeName = trim($safeName, '.');
        if ($safeName === '') {
            $safeName = 'download';
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . $file['file_size']);
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        readfile($path);
        exit;
    }
}

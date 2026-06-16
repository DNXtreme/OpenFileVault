<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\CSRF;
use App\Helpers\Database;
use App\Helpers\Middleware;
use App\Helpers\Security;
use App\Helpers\Session;
use App\Helpers\View;
use App\Models\Audit;
use App\Models\File;
use App\Models\Share;
use App\Models\User;

class AdminController
{
    private const ALLOWED_SETTINGS_KEYS = [
        'site_name', 'site_description', 'admin_email',
        'session_timeout', 'password_min_length', 'rate_limit_login', 'rate_limit_upload',
        'upload_max_size', 'default_storage_limit',
    ];

    private function requireAdmin(): bool
    {
        if (!Middleware::auth()) return false;

        $sessionRole = \App\Helpers\Session::get('role', 'user');
        if ($sessionRole === 'admin') {
            return true;
        }

        $userId = Auth::id();
        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user || ($user['role'] ?? 'user') !== 'admin') {
            http_response_code(403);
            echo 'Access denied. Admin only.';
            return false;
        }

        \App\Helpers\Session::set('role', $user['role']);
        return true;
    }

    private function render(string $template, array $data): void
    {
        View::render($template, $data, 'admin');
    }

    public function dashboard(): void
    {
        if (!$this->requireAdmin()) return;

        $db = Database::getInstance()->getConnection();
        $auditModel = new Audit();

        $totalUsers = (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $totalFiles = (int) $db->query('SELECT COUNT(*) FROM files WHERE is_deleted = 0')->fetchColumn();
        $totalStorage = (int) $db->query('SELECT COALESCE(SUM(storage_used), 0) FROM users')->fetchColumn();
        $totalShares = (int) $db->query('SELECT COUNT(*) FROM shares WHERE is_active = 1')->fetchColumn();
        $totalDownloads = (int) $db->query('SELECT COUNT(*) FROM download_log')->fetchColumn();
        $recentActivity = $auditModel->getRecent(15);
        $actionCounts = $auditModel->getActionCounts();

        $this->render('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'totalUsers' => $totalUsers,
            'totalFiles' => $totalFiles,
            'totalStorage' => $totalStorage,
            'totalShares' => $totalShares,
            'totalDownloads' => $totalDownloads,
            'recentActivity' => $recentActivity,
            'actionCounts' => $actionCounts,
        ]);
    }

    public function users(): void
    {
        if (!$this->requireAdmin()) return;

        $db = Database::getInstance()->getConnection();
        $search = $_GET['search'] ?? '';

        if ($search) {
            $stmt = $db->prepare('SELECT * FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY created_at DESC');
            $stmt->execute(['%' . $search . '%', '%' . $search . '%']);
        } else {
            $stmt = $db->query('SELECT * FROM users ORDER BY created_at DESC');
        }
        $users = $stmt->fetchAll();

        $this->render('admin/users', [
            'title' => 'User Management',
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function files(): void
    {
        if (!$this->requireAdmin()) return;

        $db = Database::getInstance()->getConnection();
        $search = $_GET['search'] ?? '';

        if ($search) {
            $stmt = $db->prepare(
                'SELECT f.*, u.username FROM files f
                 JOIN users u ON f.user_id = u.id
                 WHERE f.original_name LIKE ? AND f.is_deleted = 0
                 ORDER BY f.created_at DESC'
            );
            $stmt->execute(['%' . $search . '%']);
        } else {
            $stmt = $db->query(
                'SELECT f.*, u.username FROM files f
                 JOIN users u ON f.user_id = u.id
                 WHERE f.is_deleted = 0
                 ORDER BY f.created_at DESC LIMIT 100'
            );
        }
        $files = $stmt->fetchAll();

        $this->render('admin/files', [
            'title' => 'File Management',
            'files' => $files,
            'search' => $search,
        ]);
    }

    public function shares(): void
    {
        if (!$this->requireAdmin()) return;

        $db = Database::getInstance()->getConnection();
        $stmt = $db->query(
            'SELECT s.*, f.original_name, u.username FROM shares s
             JOIN files f ON s.file_id = f.id
             JOIN users u ON s.user_id = u.id
             ORDER BY s.created_at DESC LIMIT 100'
        );
        $shares = $stmt->fetchAll();

        $this->render('admin/shares', [
            'title' => 'Share Links',
            'shares' => $shares,
        ]);
    }

    public function audit(): void
    {
        if (!$this->requireAdmin()) return;

        $auditModel = new Audit();
        $logs = $auditModel->getRecent(200);

        $this->render('admin/audit', [
            'title' => 'Audit Log',
            'logs' => $logs,
        ]);
    }

    public function settings(): void
    {
        if (!$this->requireAdmin()) return;

        $db = Database::getInstance()->getConnection();
        $stmt = $db->query('SELECT * FROM site_settings ORDER BY key');
        $settings = $stmt->fetchAll();

        $this->render('admin/settings', [
            'title' => 'Site Settings',
            'settings' => $settings,
        ]);
    }

    public function updateUser(): void
    {
        if (!$this->requireAdmin()) return;
        if (!Middleware::csrf()) return;

        $userId = Security::sanitizeInt($_POST['user_id'] ?? 0);
        $action = $_POST['admin_action'] ?? '';

        if ($userId <= 0 || $action === '') {
            Session::flash('error', 'Invalid request.');
            View::redirect('/admin/users');
            return;
        }

        $db = Database::getInstance()->getConnection();
        $auditModel = new Audit();

        match ($action) {
            'suspend' => $db->prepare('UPDATE users SET is_verified = 0 WHERE id = ? AND id != 1')->execute([$userId]),
            'activate' => $db->prepare('UPDATE users SET is_verified = 1 WHERE id = ?')->execute([$userId]),
            'make_admin' => $db->prepare('UPDATE users SET role = ? WHERE id = ? AND id != 1')->execute(['admin', $userId]),
            'remove_admin' => $db->prepare('UPDATE users SET role = ? WHERE id = ? AND id != 1')->execute(['user', $userId]),
            'delete' => $db->prepare('DELETE FROM users WHERE id = ? AND id != 1')->execute([$userId]),
            default => null,
        };

        $auditModel->log(Auth::id(), 'admin_user_' . $action, 'user', $userId);
        Session::flash('success', 'User action completed: ' . $action . '.');
        View::redirect('/admin/users');
    }

    public function deleteFile(): void
    {
        if (!$this->requireAdmin()) return;
        if (!Middleware::csrf()) return;

        $fileId = Security::sanitizeInt($_POST['file_id'] ?? 0);
        $db = Database::getInstance()->getConnection();
        $auditModel = new Audit();

        $fileRow = $db->prepare('SELECT stored_name, file_size, user_id FROM files WHERE id = ?');
        $fileRow->execute([$fileId]);
        $fileData = $fileRow->fetch();

        $db->prepare('UPDATE files SET is_deleted = 1, deleted_at = datetime(\'now\') WHERE id = ?')->execute([$fileId]);

        if ($fileData) {
            $path = UPLOAD_PATH . '/' . $fileData['stored_name'];
            if (file_exists($path)) @unlink($path);

            $userModel = new User();
            $userModel->updateStorageUsed((int) $fileData['user_id'], -(int) $fileData['file_size']);
        }

        $auditModel->log(Auth::id(), 'admin_file_delete', 'file', $fileId);
        Session::flash('success', 'File deleted.');
        View::redirect('/admin/files');
    }

    public function disableShare(): void
    {
        if (!$this->requireAdmin()) return;
        if (!Middleware::csrf()) return;

        $shareId = Security::sanitizeInt($_POST['share_id'] ?? 0);
        $db = Database::getInstance()->getConnection();
        $auditModel = new Audit();

        $db->prepare('UPDATE shares SET is_active = 0 WHERE id = ?')->execute([$shareId]);
        $auditModel->log(Auth::id(), 'admin_share_disable', 'share', $shareId);
        Session::flash('success', 'Share link disabled.');
        View::redirect('/admin/shares');
    }

    public function updateSettings(): void
    {
        if (!$this->requireAdmin()) return;
        if (!Middleware::csrf()) return;

        $db = Database::getInstance()->getConnection();
        $auditModel = new Audit();

        $stmt = $db->prepare('UPDATE site_settings SET value = ?, updated_at = datetime(\'now\') WHERE key = ?');
        $updated = [];
        foreach ($_POST as $key => $value) {
            if ($key === '_csrf') continue;
            if (!in_array($key, self::ALLOWED_SETTINGS_KEYS, true)) continue;
            $stmt->execute([$value, $key]);
            $updated[] = $key;
        }

        $auditModel->log(Auth::id(), 'admin_settings_update', 'settings', null, json_encode($updated));
        Session::flash('success', 'Settings updated.');
        View::redirect('/admin/settings');
    }

    public function downloadFile(): void
    {
        if (!$this->requireAdmin()) return;

        $fileId = Security::sanitizeInt($_GET['id'] ?? 0);
        $db = Database::getInstance()->getConnection();

        $stmt = $db->prepare('SELECT * FROM files WHERE id = ? AND is_deleted = 0');
        $stmt->execute([$fileId]);
        $file = $stmt->fetch();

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
        $safeName = trim($safeName, '.');
        if ($safeName === '') $safeName = 'download';

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . $file['file_size']);
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        readfile($path);
        exit;
    }
}

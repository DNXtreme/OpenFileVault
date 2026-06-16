<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class File
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM files WHERE id = ? AND is_deleted = 0');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByIdWithOwnership(int $id, int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM files WHERE id = ? AND user_id = ? AND is_deleted = 0'
        );
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO files (user_id, original_name, stored_name, mime_type, file_size, file_hash) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['original_name'],
            $data['stored_name'],
            $data['mime_type'],
            $data['file_size'],
            $data['file_hash'],
        ]);

        $fileId = (int) $this->db->lastInsertId();

        $userModel = new User();
        $userModel->updateStorageUsed($data['user_id'], (int) $data['file_size']);

        return $fileId;
    }

    public function delete(int $id, int $userId): bool
    {
        $file = $this->findByIdWithOwnership($id, $userId);
        if (!$file) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE files SET is_deleted = 1, deleted_at = datetime('now') WHERE id = ?"
        );
        $result = $stmt->execute([$id]);

        if ($result) {
            $storagePath = UPLOAD_PATH . '/' . $file['stored_name'];
            if (file_exists($storagePath)) {
                @unlink($storagePath);
            }

            $userModel = new User();
            $userModel->updateStorageUsed($userId, -(int) $file['file_size']);
        }

        return $result;
    }

    public function getUserFiles(int $userId, int $limit = 50, int $offset = 0, string $search = ''): array
    {
        $where = 'WHERE user_id = ? AND is_deleted = 0';
        $params = [$userId];

        if ($search !== '') {
            $where .= ' AND original_name LIKE ?';
            $params[] = '%' . $search . '%';
        }

        $params[] = $limit;
        $params[] = $offset;

        $stmt = $this->db->prepare(
            "SELECT * FROM files {$where} ORDER BY created_at DESC LIMIT ? OFFSET ?"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getUserFileCount(int $userId, string $search = ''): int
    {
        $where = 'WHERE user_id = ? AND is_deleted = 0';
        $params = [$userId];

        if ($search !== '') {
            $where .= ' AND original_name LIKE ?';
            $params[] = '%' . $search . '%';
        }

        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM files {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetch()['count'];
    }

    public function findByHash(string $hash): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM files WHERE file_hash = ? AND is_deleted = 0'
        );
        $stmt->execute([$hash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Share
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM shares WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByToken(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, f.original_name, f.stored_name, f.mime_type, f.file_size
             FROM shares s
             JOIN files f ON s.file_id = f.id
             WHERE s.token = ? AND s.is_active = 1 AND f.is_deleted = 0'
        );
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $config = require CONFIG_PATH . '/config.php';
        $token = bin2hex(random_bytes($config['share']['token_length']));

        $passwordHash = null;
        if (!empty($data['password'])) {
            $passwordHash = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }

        $expiresAt = null;
        if (!empty($data['expiry_days'])) {
            $days = min((int) $data['expiry_days'], $config['share']['max_expiry_days']);
            $expiresAt = date('Y-m-d H:i:s', strtotime("+{$days} days"));
        }

        $downloadLimit = null;
        if (!empty($data['download_limit'])) {
            $downloadLimit = (int) $data['download_limit'];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO shares (file_id, user_id, token, password_hash, expires_at, download_limit) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['file_id'],
            $data['user_id'],
            $token,
            $passwordHash,
            $expiresAt,
            $downloadLimit,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function deactivate(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE shares SET is_active = 0 WHERE id = ? AND user_id = ?'
        );
        return $stmt->execute([$id, $userId]);
    }

    public function canDownload(array $share): bool
    {
        if (!$share['is_active']) {
            return false;
        }

        if ($share['expires_at'] !== null && strtotime($share['expires_at']) < time()) {
            return false;
        }

        if ($share['download_limit'] !== null &&
            (int) $share['download_count'] >= (int) $share['download_limit']) {
            return false;
        }

        return true;
    }

    public function verifyPassword(array $share, string $password): bool
    {
        if ($share['password_hash'] === null) {
            return true;
        }
        return password_verify($password, $share['password_hash']);
    }

    public function incrementDownload(int $shareId): void
    {
        $this->db->prepare('UPDATE shares SET download_count = download_count + 1 WHERE id = ?')
                  ->execute([$shareId]);
    }

    public function logDownload(int $shareId, string $ip, string $userAgent): void
    {
        $this->db->prepare(
            'INSERT INTO download_log (share_id, ip_address, user_agent) VALUES (?, ?, ?)'
        )->execute([$shareId, $ip, substr($userAgent, 0, 512)]);
    }

    public function getUserShares(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, f.original_name, f.file_size
             FROM shares s
             JOIN files f ON s.file_id = f.id
             WHERE s.user_id = ?
             ORDER BY s.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getFileShares(int $fileId, int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM shares WHERE file_id = ? AND user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$fileId, $userId]);
        return $stmt->fetchAll();
    }

    public function deleteByFile(int $fileId, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM shares WHERE file_id = ? AND user_id = ?');
        return $stmt->execute([$fileId, $userId]);
    }

    public function getDownloadStats(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(dl.id) as total_downloads
             FROM download_log dl
             JOIN shares s ON dl.share_id = s.id
             WHERE s.user_id = ?'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
}

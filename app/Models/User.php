<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class User
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $data['username'],
            $data['email'],
            $data['password_hash'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    private const ALLOWED_UPDATE_COLUMNS = [
        'username', 'email', 'password_hash', 'theme', 'storage_limit',
        'is_verified', 'storage_used',
    ];

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];

        foreach ($data as $key => $value) {
            if (!in_array($key, self::ALLOWED_UPDATE_COLUMNS, true)) {
                continue;
            }
            $fields[] = "{$key} = ?";
            $values[] = $value;
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "updated_at = datetime('now')";
        $values[] = $id;

        $stmt = $this->db->prepare(
            'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?'
        );
        return $stmt->execute($values);
    }

    public function updateStorageUsed(int $userId, int $delta): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET storage_used = MAX(0, storage_used + ?) WHERE id = ?'
        );
        return $stmt->execute([$delta, $userId]);
    }

    public function getStorageUsage(int $userId): array
    {
        $user = $this->findById($userId);
        if (!$user) {
            return ['used' => 0, 'limit' => 0, 'percentage' => 0];
        }

        $used = (int) $user['storage_used'];
        $limit = (int) $user['storage_limit'];

        return [
            'used'       => $used,
            'limit'      => $limit,
            'percentage' => $limit > 0 ? round(($used / $limit) * 100, 1) : 0,
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;
use App\Helpers\Security;

class Audit
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function log(
        ?int $userId,
        string $action,
        ?string $resource = null,
        ?int $resourceId = null,
        ?string $details = null
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO audit_log (user_id, action, resource, resource_id, details, ip_address, user_agent, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, datetime(\'now\'))'
        );
        $stmt->execute([
            $userId,
            $action,
            $resource,
            $resourceId,
            $details,
            Security::getIp(),
            substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 512),
        ]);
    }

    public function getRecent(int $limit = 50, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.username FROM audit_log a
             LEFT JOIN users u ON a.user_id = u.id
             ORDER BY a.created_at DESC LIMIT ? OFFSET ?'
        );
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    public function getByAction(string $action, int $limit = 50): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.username FROM audit_log a
             LEFT JOIN users u ON a.user_id = u.id
             WHERE a.action = ?
             ORDER BY a.created_at DESC LIMIT ?'
        );
        $stmt->execute([$action, $limit]);
        return $stmt->fetchAll();
    }

    public function getCount(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM audit_log')->fetchColumn();
    }

    public function getFailedLogins(int $limit = 50): array
    {
        return $this->getByAction('login_failed', $limit);
    }

    public function getLoginAttempts(int $limit = 50): array
    {
        return $this->getByAction('login', $limit);
    }

    public function getActionCounts(): array
    {
        $stmt = $this->db->query(
            'SELECT action, COUNT(*) as count FROM audit_log GROUP BY action ORDER BY count DESC'
        );
        return $stmt->fetchAll();
    }
}

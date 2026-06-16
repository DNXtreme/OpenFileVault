<?php

declare(strict_types=1);

namespace App\Helpers;

class RateLimiter
{
    private static function getDb(): \PDO
    {
        return Database::getInstance()->getConnection();
    }

    public static function attempt(string $ip, string $action, int $maxAttempts, int $windowSeconds): bool
    {
        $db = self::getDb();
        self::cleanup($db, $windowSeconds);

        $stmt = $db->prepare(
            'SELECT id, attempts, first_attempt_at FROM rate_limits WHERE ip_address = ? AND action = ?'
        );
        $stmt->execute([$ip, $action]);
        $row = $stmt->fetch();

        if ($row) {
            $elapsed = time() - strtotime($row['first_attempt_at']);

            if ($elapsed < $windowSeconds) {
                if ((int)$row['attempts'] >= $maxAttempts) {
                    return false;
                }

                $db->prepare('UPDATE rate_limits SET attempts = attempts + 1 WHERE id = ?')
                   ->execute([$row['id']]);
                return true;
            }

            $db->prepare('UPDATE rate_limits SET attempts = 1, first_attempt_at = datetime(\'now\') WHERE id = ?')
               ->execute([$row['id']]);
            return true;
        }

        $db->prepare('INSERT INTO rate_limits (ip_address, action, attempts, first_attempt_at) VALUES (?, ?, 1, datetime(\'now\'))')
           ->execute([$ip, $action]);
        return true;
    }

    private static function cleanup(\PDO $db, int $windowSeconds): void
    {
        $cutoff = date('Y-m-d H:i:s', time() - $windowSeconds);
        $db->prepare('DELETE FROM rate_limits WHERE first_attempt_at < ?')->execute([$cutoff]);
    }

    public static function remaining(string $ip, string $action, int $maxAttempts, int $windowSeconds): int
    {
        $db = self::getDb();
        $stmt = $db->prepare(
            'SELECT attempts, first_attempt_at FROM rate_limits WHERE ip_address = ? AND action = ?'
        );
        $stmt->execute([$ip, $action]);
        $row = $stmt->fetch();

        if (!$row) {
            return $maxAttempts;
        }

        $elapsed = time() - strtotime($row['first_attempt_at']);
        if ($elapsed >= $windowSeconds) {
            return $maxAttempts;
        }

        return max(0, $maxAttempts - (int)$row['attempts']);
    }

    public static function getRetryAfter(string $ip, string $action, int $windowSeconds): int
    {
        $db = self::getDb();
        $stmt = $db->prepare(
            'SELECT first_attempt_at FROM rate_limits WHERE ip_address = ? AND action = ?'
        );
        $stmt->execute([$ip, $action]);
        $row = $stmt->fetch();

        if (!$row) {
            return 0;
        }

        $elapsed = time() - strtotime($row['first_attempt_at']);
        return max(0, $windowSeconds - $elapsed);
    }
}

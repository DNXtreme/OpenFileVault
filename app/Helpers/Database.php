<?php

declare(strict_types=1);

namespace App\Helpers;

class Database
{
    private static ?self $instance = null;
    private \PDO $pdo;

    private function __construct()
    {
        $config = require CONFIG_PATH . '/config.php';
        $dbPath = $config['database']['path'];

        $dir = dirname($dbPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        $this->pdo = new \PDO('sqlite:' . $dbPath, null, null, [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        $this->pdo->exec('PRAGMA journal_mode=WAL');
        $this->pdo->exec('PRAGMA foreign_keys=ON');
        $this->pdo->exec('PRAGMA busy_timeout=5000');

        $this->migrate();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection(): \PDO
    {
        return $this->pdo;
    }

    private function migrate(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                storage_used INTEGER NOT NULL DEFAULT 0,
                storage_limit INTEGER NOT NULL DEFAULT 1073741824,
                theme TEXT NOT NULL DEFAULT 'light' CHECK(theme IN ('light','dark')),
                is_verified INTEGER NOT NULL DEFAULT 0,
                verification_token TEXT,
                reset_token TEXT,
                reset_expires TEXT,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                updated_at TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS files (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                original_name TEXT NOT NULL,
                stored_name TEXT NOT NULL,
                mime_type TEXT NOT NULL,
                file_size INTEGER NOT NULL,
                file_hash TEXT NOT NULL,
                is_deleted INTEGER NOT NULL DEFAULT 0,
                deleted_at TEXT,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS shares (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                file_id INTEGER NOT NULL,
                user_id INTEGER NOT NULL,
                token TEXT NOT NULL UNIQUE,
                password_hash TEXT,
                expires_at TEXT,
                download_limit INTEGER,
                download_count INTEGER NOT NULL DEFAULT 0,
                is_active INTEGER NOT NULL DEFAULT 1,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS download_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                share_id INTEGER NOT NULL,
                ip_address TEXT NOT NULL,
                user_agent TEXT,
                downloaded_at TEXT NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY (share_id) REFERENCES shares(id) ON DELETE CASCADE
            )
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS rate_limits (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                ip_address TEXT NOT NULL,
                action TEXT NOT NULL,
                attempts INTEGER NOT NULL DEFAULT 1,
                first_attempt_at TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_files_user ON files(user_id)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_files_hash ON files(file_hash)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_shares_token ON shares(token)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_shares_file ON shares(file_id)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_dl_share ON download_log(share_id)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_rl_ip ON rate_limits(ip_address, action)");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS audit_log (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER,
                action TEXT NOT NULL,
                resource TEXT,
                resource_id INTEGER,
                details TEXT,
                ip_address TEXT,
                user_agent TEXT,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS site_settings (
                key TEXT PRIMARY KEY,
                value TEXT,
                updated_at TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_audit_user ON audit_log(user_id)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_audit_action ON audit_log(action)");
        $this->pdo->exec("CREATE INDEX IF NOT EXISTS idx_audit_time ON audit_log(created_at)");

        $this->migrate_v2();

        $this->seedDefaults();
    }

    private function migrate_v2(): void
    {
        $cols = $this->getColumns('users');
        if (!in_array('role', $cols, true)) {
            $this->pdo->exec("ALTER TABLE users ADD COLUMN role TEXT NOT NULL DEFAULT 'user'");
        }
    }

    private function getColumns(string $table): array
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
            throw new \InvalidArgumentException('Invalid table name');
        }
        $stmt = $this->pdo->query("PRAGMA table_info($table)");
        $cols = [];
        while ($row = $stmt->fetch()) {
            $cols[] = $row['name'];
        }
        return $cols;
    }

    private function seedDefaults(): void
    {
        $defaults = [
            'site_name' => 'OpenFileVault',
            'site_description' => 'Self-hosted, secure, lightweight file sharing platform',
            'admin_email' => '',
            'upload_max_size' => '104857600',
            'default_storage_limit' => '1073741824',
            'session_timeout' => '7200',
            'password_min_length' => '8',
            'rate_limit_login' => '5',
            'rate_limit_upload' => '30',
        ];

        $stmt = $this->pdo->prepare('INSERT OR IGNORE INTO site_settings (key, value) VALUES (?, ?)');
        foreach ($defaults as $key => $value) {
            $stmt->execute([$key, $value]);
        }
    }
}

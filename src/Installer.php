<?php

class Installer {
    private $db;
    private $errors = [];
    private $success = [];

    public function __construct() {
        require_once __DIR__ . '/../config/config.php';
        require_once __DIR__ . '/../config/database.php';
        $this->db = Database::getInstance();
    }

    public function checkRequirements() {
        $requirements = [
            'PHP Version' => version_compare(PHP_VERSION, '8.0.0', '>=') ? '✓' : '✗ (Requires PHP 8.0+)',
            'PDO SQLite' => extension_loaded('pdo_sqlite') ? '✓' : '✗ (PDO SQLite required)',
            'Session Support' => extension_loaded('session') ? '✓' : '✗ (Session support required)',
            'File Permissions' => is_writable(__DIR__ . '/../database') ? '✓' : '✗ (Database directory not writable)',
            'Config File' => file_exists(__DIR__ . '/../config/config.php') ? '✓' : '✗ (Config file missing)',
        ];

        return $requirements;
    }

    public function isInstalled() {
        try {
            // Check if database file exists and has users table
            if (!file_exists(DB_PATH)) {
                return false;
            }

            $result = $this->db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
            $usersTable = $result->fetch();

            if (!$usersTable) {
                return false;
            }

            // Check if admin user exists
            $adminCheck = $this->db->query("SELECT COUNT(*) as count FROM users WHERE username = 'admin'")->fetch();
            return $adminCheck['count'] > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    public function installDatabase() {
        try {
            // Create database schema
            $schema = "
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                email TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                last_login DATETIME
            );

            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                color TEXT DEFAULT '#3B82F6',
                icon TEXT,
                user_id INTEGER NOT NULL DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            );

            CREATE TABLE IF NOT EXISTS bookmarks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                category_id INTEGER,
                url TEXT NOT NULL,
                title TEXT NOT NULL,
                description TEXT,
                favicon TEXT,
                screenshot TEXT,
                is_favorite INTEGER DEFAULT 0,
                is_archived INTEGER DEFAULT 0,
                visit_count INTEGER DEFAULT 0,
                notes TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            );

            CREATE TABLE IF NOT EXISTS tags (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT UNIQUE NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS bookmark_tags (
                bookmark_id INTEGER,
                tag_id INTEGER,
                PRIMARY KEY (bookmark_id, tag_id),
                FOREIGN KEY (bookmark_id) REFERENCES bookmarks(id) ON DELETE CASCADE,
                FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
            );

            CREATE INDEX IF NOT EXISTS idx_bookmarks_url ON bookmarks(url);
            CREATE INDEX IF NOT EXISTS idx_bookmarks_title ON bookmarks(title);
            CREATE INDEX IF NOT EXISTS idx_bookmarks_favorite ON bookmarks(is_favorite);
            CREATE INDEX IF NOT EXISTS idx_bookmarks_created ON bookmarks(created_at);
            CREATE INDEX IF NOT EXISTS idx_tags_name ON tags(name);
            CREATE INDEX IF NOT EXISTS idx_categories_user ON categories(user_id);
            CREATE INDEX IF NOT EXISTS idx_bookmarks_user ON bookmarks(user_id);
            ";

            $this->db->getConnection()->exec($schema);
            $this->success[] = "Database schema created successfully.";

            return true;
        } catch (Exception $e) {
            $this->errors[] = "Failed to create database schema: " . $e->getMessage();
            return false;
        }
    }

    public function createAdminUser($username, $password, $email = null) {
        try {
            // Check if admin already exists
            $existingAdmin = $this->db->query("SELECT id FROM users WHERE username = ?", [$username])->fetch();
            if ($existingAdmin) {
                $this->errors[] = "Admin user already exists.";
                return false;
            }

            // Create admin user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $adminId = $this->db->insert('users', [
                'username' => $username,
                'password' => $hashedPassword,
                'email' => $email
            ]);

            // Create default categories for admin
            $defaultCategories = [
                ['name' => 'Work', 'color' => '#3B82F6', 'icon' => 'briefcase'],
                ['name' => 'Personal', 'color' => '#10B981', 'icon' => 'user'],
                ['name' => 'News', 'color' => '#F59E0B', 'icon' => 'newspaper'],
                ['name' => 'Entertainment', 'color' => '#EF4444', 'icon' => 'film'],
                ['name' => 'Technology', 'color' => '#8B5CF6', 'icon' => 'cpu'],
                ['name' => 'Learning', 'color' => '#06B6D4', 'icon' => 'academic-cap']
            ];

            foreach ($defaultCategories as $category) {
                $this->db->insert('categories', [
                    'name' => $category['name'],
                    'color' => $category['color'],
                    'icon' => $category['icon'],
                    'user_id' => $adminId
                ]);
            }

            $this->success[] = "Admin user created successfully.";
            $this->success[] = "Default categories created successfully.";

            return true;
        } catch (Exception $e) {
            $this->errors[] = "Failed to create admin user: " . $e->getMessage();
            return false;
        }
    }

    public function runMigration() {
        try {
            // Check if we need to run migrations
            $this->migrateUserIdColumns();
            $this->success[] = "Database migrations completed successfully.";
            return true;
        } catch (Exception $e) {
            $this->errors[] = "Migration failed: " . $e->getMessage();
            return false;
        }
    }

    private function migrateUserIdColumns() {
        // Check if user_id column exists in bookmarks table
        $result = $this->db->query("PRAGMA table_info(bookmarks)");
        $columns = [];
        while ($row = $result->fetch()) {
            $columns[] = $row['name'];
        }

        if (!in_array('user_id', $columns)) {
            $this->db->query("ALTER TABLE bookmarks ADD COLUMN user_id INTEGER NOT NULL DEFAULT 1");
            $this->success[] = "Added user_id column to bookmarks table.";
        }

        // Check if user_id column exists in categories table
        $result = $this->db->query("PRAGMA table_info(categories)");
        $columns = [];
        while ($row = $result->fetch()) {
            $columns[] = $row['name'];
        }

        if (!in_array('user_id', $columns)) {
            $this->db->query("ALTER TABLE categories ADD COLUMN user_id INTEGER NOT NULL DEFAULT 1");
            $this->success[] = "Added user_id column to categories table.";
        }
    }

    public function cleanup() {
        // Clean up old migration files if they exist
        $filesToClean = [
            __DIR__ . '/../migrate_database.php',
            __DIR__ . '/../database/schema.sql'
        ];

        foreach ($filesToClean as $file) {
            if (file_exists($file)) {
                unlink($file);
                $this->success[] = "Cleaned up old file: " . basename($file);
            }
        }
    }

    public function getErrors() {
        return $this->errors;
    }

    public function addError($message) {
        $this->errors[] = $message;
    }

    public function getSuccess() {
        return $this->success;
    }

    public function createInstallLock() {
        file_put_contents(__DIR__ . '/../database/.installed', date('Y-m-d H:i:s'));
    }

    public function removeInstallLock() {
        $lockFile = __DIR__ . '/../database/.installed';
        if (file_exists($lockFile)) {
            unlink($lockFile);
        }
    }
}
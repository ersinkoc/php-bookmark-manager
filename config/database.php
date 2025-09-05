<?php

require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new PDO('sqlite:' . DB_PATH);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = ?";
        }
        $setClause = implode(', ', $setParts);
        
        $sql = "UPDATE $table SET $setClause WHERE $where";
        $params = array_merge(array_values($data), $whereParams);
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    public function commit() {
        return $this->pdo->commit();
    }

    public function rollback() {
        return $this->pdo->rollback();
    }
}

function initDatabase() {
    $db = Database::getInstance();
    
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
    
    $db->getConnection()->exec($schema);
    
    // Run migrations to handle existing databases
    runDatabaseMigrations($db);
    
    // Only create default categories if no categories exist and we have a user
    $existingCategories = $db->query("SELECT COUNT(*) as count FROM categories")->fetch();
    $existingUsers = $db->query("SELECT COUNT(*) as count FROM users")->fetch();
    
    if ($existingCategories['count'] == 0 && $existingUsers['count'] > 0) {
        $userId = $db->query("SELECT id FROM users LIMIT 1")->fetch()['id'];
        $defaultCategories = [
            ['name' => 'Work', 'color' => '#3B82F6', 'icon' => 'briefcase', 'user_id' => $userId],
            ['name' => 'Personal', 'color' => '#10B981', 'icon' => 'user', 'user_id' => $userId],
            ['name' => 'News', 'color' => '#F59E0B', 'icon' => 'newspaper', 'user_id' => $userId],
            ['name' => 'Entertainment', 'color' => '#EF4444', 'icon' => 'film', 'user_id' => $userId],
            ['name' => 'Technology', 'color' => '#8B5CF6', 'icon' => 'cpu', 'user_id' => $userId],
            ['name' => 'Learning', 'color' => '#06B6D4', 'icon' => 'academic-cap', 'user_id' => $userId]
        ];
        
        foreach ($defaultCategories as $category) {
            $db->insert('categories', $category);
        }
    }
}

function runDatabaseMigrations($db) {
    try {
        // Check if user_id column exists in categories table
        $result = $db->query("PRAGMA table_info(categories)");
        $columns = [];
        while ($row = $result->fetch()) {
            $columns[] = $row['name'];
        }

        if (!in_array('user_id', $columns)) {
            $db->query("ALTER TABLE categories ADD COLUMN user_id INTEGER NOT NULL DEFAULT 1");
            $db->query("UPDATE categories SET user_id = 1 WHERE user_id IS NULL");
        }

        // Check if user_id column exists in bookmarks table and is NOT NULL
        $result = $db->query("PRAGMA table_info(bookmarks)");
        $columns = [];
        $notNullColumns = [];
        while ($row = $result->fetch()) {
            $columns[] = $row['name'];
            if ($row['notnull'] == 1) {
                $notNullColumns[] = $row['name'];
            }
        }

        if (!in_array('user_id', $columns)) {
            $db->query("ALTER TABLE bookmarks ADD COLUMN user_id INTEGER NOT NULL DEFAULT 1");
        } elseif (!in_array('user_id', $notNullColumns)) {
            // user_id exists but is nullable, make it NOT NULL
            $db->query("UPDATE bookmarks SET user_id = 1 WHERE user_id IS NULL");
            // SQLite doesn't support ALTER COLUMN NOT NULL directly, so we need to recreate the table
            $db->query("CREATE TABLE bookmarks_new (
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
            )");
            
            $db->query("INSERT INTO bookmarks_new SELECT id, user_id, category_id, url, title, description, favicon, screenshot, is_favorite, is_archived, visit_count, notes, created_at, updated_at FROM bookmarks");
            $db->query("DROP TABLE bookmarks");
            $db->query("ALTER TABLE bookmarks_new RENAME TO bookmarks");
        }

        // Create missing indexes
        $db->query("CREATE INDEX IF NOT EXISTS idx_categories_user ON categories(user_id)");
        $db->query("CREATE INDEX IF NOT EXISTS idx_bookmarks_user ON bookmarks(user_id)");
        
    } catch (Exception $e) {
        // Log error but continue
        error_log("Migration error: " . $e->getMessage());
    }
}

// Auto-initialize database if it exists but tables are missing
function autoInitDatabase() {
    try {
        // Check if database file exists
        if (!file_exists(DB_PATH)) {
            return false; // Database doesn't exist - let installer handle it
        }
        
        $db = Database::getInstance();
        
        // Check if users table exists
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
        $usersTable = $result->fetch();
        
        if (!$usersTable) {
            // Database file exists but no tables - need full initialization
            initDatabase();
            return 'initialized';
        }
        
        // Check if bookmarks table exists
        $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='bookmarks'");
        $bookmarksTable = $result->fetch();
        
        if (!$bookmarksTable) {
            // Users table exists but bookmarks doesn't - need migration
            initDatabase();
            return 'initialized';
        }
        
        return false; // No initialization needed
    } catch (Exception $e) {
        // If database is corrupted, remove it and let installer handle
        if (file_exists(DB_PATH)) {
            unlink(DB_PATH);
        }
        return false;
    }
}
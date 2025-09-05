<?php

// Secure database filename configuration
function getDatabasePath() {
    $databaseDir = __DIR__ . '/../database';
    
    // Ensure database directory exists
    if (!file_exists($databaseDir)) {
        mkdir($databaseDir, 0755, true);
    }
    
    // Look for existing .db files
    $dbFiles = glob($databaseDir . '/*.db');
    
    if (empty($dbFiles)) {
        // Generate a random database filename
        $randomName = generateRandomString(32) . '.db';
        define('DB_PATH', $databaseDir . '/' . $randomName);
        
        // Create a .dbinfo file to store the database filename
        file_put_contents($databaseDir . '/.dbinfo', $randomName);
    } else {
        // Use the first .db file found
        define('DB_PATH', $dbFiles[0]);
        
        // Update .dbinfo if it doesn't match
        $dbInfoFile = $databaseDir . '/.dbinfo';
        if (file_exists($dbInfoFile)) {
            $storedName = trim(file_get_contents($dbInfoFile));
            if ($storedName !== basename($dbFiles[0])) {
                file_put_contents($dbInfoFile, basename($dbFiles[0]));
            }
        } else {
            file_put_contents($dbInfoFile, basename($dbFiles[0]));
        }
    }
    
    return DB_PATH;
}

// Generate cryptographically secure random string
function generateRandomString($length = 32) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}

// Initialize database path
getDatabasePath();

define('SITE_NAME', 'Bookmark Manager');
define('SITE_URL', 'http://localhost/bookmark-manager');

define('ALLOW_SIGNUP', true);
define('SESSION_LIFETIME', 86400); // 24 hours

define('DEFAULT_PASSWORD', 'admin123');
define('REQUIRE_PASSWORD_CHANGE', true);

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);

define('APP_VERSION', '1.0.0');
define('APP_DEBUG', true);
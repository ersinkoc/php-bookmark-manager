<?php

class SessionHelper {
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function login($userId, $username) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();
        
        $db = Database::getInstance();
        $db->update('users', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$userId]);
    }

    public function logout() {
        session_destroy();
        unset($_SESSION);
    }

    public function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function getCurrentUsername() {
        return $_SESSION['username'] ?? null;
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->setFlash('error', 'Please log in to access this page');
            header('Location: /login');
            exit;
        }
        
        // Check session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            $this->logout();
            $this->setFlash('error', 'Session expired. Please log in again.');
            header('Location: /login');
            exit;
        }
        
        // Update last activity
        $_SESSION['last_activity'] = time();
    }

    public function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
    }

    public function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    public function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function verifyCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['username'] === 'admin';
    }
}
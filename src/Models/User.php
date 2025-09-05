<?php

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findById($id) {
        $stmt = $this->db->query("SELECT * FROM users WHERE id = ?", [$id]);
        return $stmt->fetch();
    }

    public function isAdmin($username) {
        $user = $this->findByUsername($username);
        return $user && $user['username'] === 'admin';
    }

    public function isAdminById($id) {
        $user = $this->findById($id);
        return $user && $user['username'] === 'admin';
    }

    public function findByUsername($username) {
        $stmt = $this->db->query("SELECT * FROM users WHERE username = ?", [$username]);
        return $stmt->fetch();
    }

    public function create($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        return $this->db->insert('users', [
            'username' => $data['username'],
            'password' => $hashedPassword,
            'email' => $data['email'] ?? null
        ]);
    }

    public function update($id, $data) {
        $updateData = [];
        
        if (isset($data['username'])) {
            $updateData['username'] = $data['username'];
        }
        
        if (isset($data['password'])) {
            $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        
        return $this->db->update('users', $updateData, 'id = ?', [$id]);
    }

    public function delete($id) {
        return $this->db->delete('users', 'id = ?', [$id]);
    }

    public function validatePassword($password) {
        return strlen($password) >= 6;
    }

    public function validateUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
    }

    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public function verifyPassword($userId, $password) {
        $user = $this->findById($userId);
        if (!$user) {
            return false;
        }
        
        return password_verify($password, $user['password']);
    }

    public function getAllUsers() {
        $stmt = $this->db->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getUserStats($userId) {
        $stmt = $this->db->query("SELECT COUNT(*) as bookmark_count FROM bookmarks WHERE user_id = ?", [$userId]);
        $bookmarkCount = $stmt->fetch()['bookmark_count'];
        
        $stmt = $this->db->query("SELECT COUNT(*) as category_count FROM categories WHERE user_id = ?", [$userId]);
        $categoryCount = $stmt->fetch()['category_count'];
        
        return [
            'bookmark_count' => $bookmarkCount,
            'category_count' => $categoryCount
        ];
    }
}
<?php

require_once __DIR__ . '/../Models/Bookmark.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Tag.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class SettingsController {
    private $bookmarkModel;
    private $categoryModel;
    private $tagModel;
    private $userModel;
    private $session;

    public function __construct() {
        $this->bookmarkModel = new Bookmark();
        $this->categoryModel = new Category();
        $this->tagModel = new Tag();
        $this->userModel = new User();
        $this->session = new SessionHelper();
        
        $this->session->requireLogin();
    }

    public function index() {
        $userId = $this->session->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        $stats = $this->bookmarkModel->getStats($userId);
        
        $pageTitle = 'Settings';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function profile() {
        $userId = $this->session->getCurrentUserId();
        $user = $this->userModel->findById($userId);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateProfileData();
            
            if ($data) {
                try {
                    $this->userModel->update($userId, $data);
                    $this->session->setFlash('success', 'Profile updated successfully!');
                    header('Location: /settings');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to update profile: ' . $e->getMessage());
                }
            }
        }
        
        $pageTitle = 'Profile Settings';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function password() {
        $userId = $this->session->getCurrentUserId();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validatePasswordData();
            
            if ($data) {
                try {
                    $this->userModel->update($userId, $data);
                    $this->session->setFlash('success', 'Password changed successfully!');
                    header('Location: /settings');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to change password: ' . $e->getMessage());
                }
            }
        }
        
        $pageTitle = 'Change Password';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function data() {
        $userId = $this->session->getCurrentUserId();
        $stats = $this->bookmarkModel->getStats($userId);
        
        $pageTitle = 'Data Management';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function exportBookmarks() {
        $userId = $this->session->getCurrentUserId();
        $format = $_GET['format'] ?? 'json';
        
        $bookmarks = $this->bookmarkModel->findAll($userId);
        
        if ($format === 'json') {
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename="bookmarks_' . date('Y-m-d') . '.json"');
            echo json_encode($bookmarks, JSON_PRETTY_PRINT);
        } elseif ($format === 'html') {
            header('Content-Type: text/html');
            header('Content-Disposition: attachment; filename="bookmarks_' . date('Y-m-d') . '.html"');
            
            echo '<!DOCTYPE html>
<html>
<head>
    <title>My Bookmarks</title>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .bookmark { margin-bottom: 20px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .bookmark h3 { margin: 0 0 5px 0; }
        .bookmark a { color: #0066cc; text-decoration: none; }
        .bookmark a:hover { text-decoration: underline; }
        .meta { color: #666; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>My Bookmarks</h1>
    <p>Exported on ' . date('Y-m-d H:i:s') . '</p>';
            
            foreach ($bookmarks as $bookmark) {
                echo '<div class="bookmark">
                    <h3><a href="' . htmlspecialchars($bookmark['url']) . '">' . htmlspecialchars($bookmark['title']) . '</a></h3>';
                if ($bookmark['description']) {
                    echo '<p>' . htmlspecialchars($bookmark['description']) . '</p>';
                }
                echo '<div class="meta">
                    Added: ' . date('Y-m-d H:i:s', strtotime($bookmark['created_at'])) . 
                    ($bookmark['visit_count'] > 0 ? ' | Visits: ' . $bookmark['visit_count'] : '') .
                    ($bookmark['category_name'] ? ' | Category: ' . htmlspecialchars($bookmark['category_name']) : '') .
                '</div></div>';
            }
            
            echo '</body></html>';
        }
        
        exit;
    }

    public function deleteAllBookmarks() {
        $userId = $this->session->getCurrentUserId();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            
            if (empty($password)) {
                $this->session->setFlash('error', 'Password is required to delete all bookmarks');
                header('Location: /settings/data');
                exit;
            }
            
            // Verify password
            if (!$this->userModel->verifyPassword($userId, $password)) {
                $this->session->setFlash('error', 'Incorrect password');
                header('Location: /settings/data');
                exit;
            }
            
            try {
                $this->bookmarkModel->deleteAll($userId);
                $this->session->setFlash('success', 'All bookmarks have been deleted successfully');
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete bookmarks');
            }
            
            header('Location: /settings/data');
            exit;
        }
        
        $totalBookmarks = $this->bookmarkModel->countTotal($userId);
        $pageTitle = 'Delete All Bookmarks';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function deleteAccount() {
        $userId = $this->session->getCurrentUserId();
        
        // Check if user is admin - admin cannot be deleted
        if ($this->userModel->isAdminById($userId)) {
            $this->session->setFlash('error', 'Admin account cannot be deleted');
            header('Location: /settings/data');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            
            if (empty($password)) {
                $this->session->setFlash('error', 'Password is required to delete your account');
                header('Location: /settings/data');
                exit;
            }
            
            // Verify password
            if (!$this->userModel->verifyPassword($userId, $password)) {
                $this->session->setFlash('error', 'Incorrect password');
                header('Location: /settings/data');
                exit;
            }
            
            try {
                // Delete all user data
                $this->bookmarkModel->deleteAll($userId);
                $this->categoryModel->deleteAll($userId);
                $this->userModel->delete($userId);
                
                // Destroy session
                $this->session->logout();
                
                header('Location: /login');
                exit;
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete account');
                header('Location: /settings/data');
                exit;
            }
        }
        
        $pageTitle = 'Delete Account';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    private function validateProfileData() {
        $data = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
        
        if (empty($data['username'])) {
            $this->session->setFlash('error', 'Username is required');
            return false;
        }
        
        if (empty($data['email'])) {
            $this->session->setFlash('error', 'Email is required');
            return false;
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->session->setFlash('error', 'Invalid email address');
            return false;
        }
        
        return $data;
    }

    private function validatePasswordData() {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        $userId = $this->session->getCurrentUserId();
        
        if (empty($currentPassword)) {
            $this->session->setFlash('error', 'Current password is required');
            return false;
        }
        
        if (empty($newPassword)) {
            $this->session->setFlash('error', 'New password is required');
            return false;
        }
        
        if (strlen($newPassword) < 6) {
            $this->session->setFlash('error', 'New password must be at least 6 characters');
            return false;
        }
        
        if ($newPassword !== $confirmPassword) {
            $this->session->setFlash('error', 'Passwords do not match');
            return false;
        }
        
        // Verify current password
        if (!$this->userModel->verifyPassword($userId, $currentPassword)) {
            $this->session->setFlash('error', 'Current password is incorrect');
            return false;
        }
        
        return [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ];
    }

    public function users() {
        // Check if current user is admin
        $currentUserId = $this->session->getCurrentUserId();
        if (!$this->userModel->isAdminById($currentUserId)) {
            $this->session->setFlash('error', 'Access denied');
            header('Location: /settings');
            exit;
        }
        
        $users = $this->userModel->getAllUsers();
        
        $pageTitle = 'User Management';
        $session = $this->session;
        $userModel = $this->userModel;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function editUser() {
        // Check if current user is admin
        $currentUserId = $this->session->getCurrentUserId();
        if (!$this->userModel->isAdminById($currentUserId)) {
            $this->session->setFlash('error', 'Access denied');
            header('Location: /settings');
            exit;
        }
        
        $userId = $_GET['id'] ?? null;
        if (!$userId) {
            header('Location: /settings/users');
            exit;
        }
        
        // Prevent admin from editing themselves
        if ($this->userModel->isAdminById($userId)) {
            $this->session->setFlash('error', 'Cannot edit admin account');
            header('Location: /settings/users');
            exit;
        }
        
        $user = $this->userModel->findById($userId);
        if (!$user) {
            $this->session->setFlash('error', 'User not found');
            header('Location: /settings/users');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateUserData();
            
            if ($data) {
                try {
                    $this->userModel->update($userId, $data);
                    $this->session->setFlash('success', 'User updated successfully!');
                    header('Location: /settings/users');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to update user: ' . $e->getMessage());
                }
            }
        }
        
        $pageTitle = 'Edit User';
        $session = $this->session;
        $editUser = $user;
        $userModel = $this->userModel;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function deleteUser() {
        // Check if current user is admin
        $currentUserId = $this->session->getCurrentUserId();
        if (!$this->userModel->isAdminById($currentUserId)) {
            $this->session->setFlash('error', 'Access denied');
            header('Location: /settings');
            exit;
        }
        
        $userId = $_POST['id'] ?? null;
        if (!$userId) {
            header('Location: /settings/users');
            exit;
        }
        
        // Prevent admin from deleting themselves or other admin
        if ($this->userModel->isAdminById($userId)) {
            $this->session->setFlash('error', 'Cannot delete admin account');
            header('Location: /settings/users');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Delete all user data
                $this->bookmarkModel->deleteAll($userId);
                $this->categoryModel->deleteAll($userId);
                $this->userModel->delete($userId);
                
                $this->session->setFlash('success', 'User deleted successfully!');
                header('Location: /settings/users');
                exit;
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete user');
                header('Location: /settings/users');
                exit;
            }
        }
        
        header('Location: /settings/users');
        exit;
    }

    private function validateUserData() {
        $data = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
        
        if (empty($data['username'])) {
            $this->session->setFlash('error', 'Username is required');
            return false;
        }
        
        if (!$this->userModel->validateUsername($data['username'])) {
            $this->session->setFlash('error', 'Username must be 3-20 characters and contain only letters, numbers, and underscores');
            return false;
        }
        
        if (!empty($data['email']) && !$this->userModel->validateEmail($data['email'])) {
            $this->session->setFlash('error', 'Invalid email address');
            return false;
        }
        
        return $data;
    }

    public function createUser() {
        // Check if current user is admin
        $currentUserId = $this->session->getCurrentUserId();
        if (!$this->userModel->isAdminById($currentUserId)) {
            $this->session->setFlash('error', 'Access denied');
            header('Location: /settings');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateNewUserData();
            
            if ($data) {
                try {
                    $this->userModel->create($data);
                    $this->session->setFlash('success', 'User created successfully!');
                    header('Location: /settings/users');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to create user: ' . $e->getMessage());
                }
            }
        }
        
        $pageTitle = 'Create User';
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function changeUserPassword() {
        // Check if current user is admin
        $currentUserId = $this->session->getCurrentUserId();
        if (!$this->userModel->isAdminById($currentUserId)) {
            $this->session->setFlash('error', 'Access denied');
            header('Location: /settings');
            exit;
        }
        
        $userId = $_GET['id'] ?? null;
        if (!$userId) {
            header('Location: /settings/users');
            exit;
        }
        
        // Prevent admin from changing their own password through this interface
        if ($this->userModel->isAdminById($userId)) {
            $this->session->setFlash('error', 'Cannot change admin password through this interface');
            header('Location: /settings/users');
            exit;
        }
        
        $user = $this->userModel->findById($userId);
        if (!$user) {
            $this->session->setFlash('error', 'User not found');
            header('Location: /settings/users');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateUserPasswordData();
            
            if ($data) {
                try {
                    $this->userModel->update($userId, $data);
                    $this->session->setFlash('success', 'Password changed successfully!');
                    header('Location: /settings/users');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to change password: ' . $e->getMessage());
                }
            }
        }
        
        $pageTitle = 'Change User Password';
        $session = $this->session;
        $editUser = $user;
        include __DIR__ . '/../../templates/layout.php';
    }

    private function validateNewUserData() {
        $data = [
            'username' => $_POST['username'] ?? '',
            'password' => $_POST['password'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
        
        if (empty($data['username'])) {
            $this->session->setFlash('error', 'Username is required');
            return false;
        }
        
        if (!$this->userModel->validateUsername($data['username'])) {
            $this->session->setFlash('error', 'Username must be 3-20 characters and contain only letters, numbers, and underscores');
            return false;
        }
        
        // Check if username already exists
        if ($this->userModel->findByUsername($data['username'])) {
            $this->session->setFlash('error', 'Username already exists');
            return false;
        }
        
        if (empty($data['password'])) {
            $this->session->setFlash('error', 'Password is required');
            return false;
        }
        
        if (!$this->userModel->validatePassword($data['password'])) {
            $this->session->setFlash('error', 'Password must be at least 6 characters');
            return false;
        }
        
        if (!empty($data['email']) && !$this->userModel->validateEmail($data['email'])) {
            $this->session->setFlash('error', 'Invalid email address');
            return false;
        }
        
        return $data;
    }

    private function validateUserPasswordData() {
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($password)) {
            $this->session->setFlash('error', 'Password is required');
            return false;
        }
        
        if (strlen($password) < 6) {
            $this->session->setFlash('error', 'Password must be at least 6 characters');
            return false;
        }
        
        if ($password !== $confirmPassword) {
            $this->session->setFlash('error', 'Passwords do not match');
            return false;
        }
        
        return [
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];
    }
}
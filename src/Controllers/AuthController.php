<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class AuthController {
    private $userModel;
    private $session;

    public function __construct() {
        $this->userModel = new User();
        $this->session = new SessionHelper();
    }

    public function login() {
        if ($this->session->isLoggedIn()) {
            header('Location: /dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!$this->session->verifyCsrfToken($csrfToken)) {
                $this->session->setFlash('error', 'Invalid CSRF token');
                include __DIR__ . '/../../templates/login.php';
                return;
            }
            
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $remember = isset($_POST['remember']);

            if (empty($username) || empty($password)) {
                $this->session->setFlash('error', 'Please enter both username and password');
                include __DIR__ . '/../../templates/login.php';
                return;
            }

            $user = $this->userModel->findByUsername($username);
            
            if ($user && password_verify($password, $user['password'])) {
                $this->session->login($user['id'], $user['username']);
                
                if ($remember) {
                    setcookie('remember_me', $user['id'], time() + (30 * 24 * 60 * 60), '/');
                }
                
                $this->session->setFlash('success', 'Welcome back!');
                header('Location: /dashboard');
                exit;
            } else {
                $this->session->setFlash('error', 'Invalid username or password');
            }
        }

        $session = $this->session;
        include __DIR__ . '/../../templates/login.php';
    }

    public function logout() {
        $this->session->logout();
        setcookie('remember_me', '', time() - 3600, '/');
        header('Location: /login');
        exit;
    }

    public function setup() {
        $db = Database::getInstance();
        
        try {
            initDatabase();
            
            $adminExists = $db->query("SELECT COUNT(*) as count FROM users")->fetch()['count'] > 0;
            
            if ($adminExists) {
                header('Location: /login');
                exit;
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $csrfToken = $_POST['csrf_token'] ?? '';
                if (!$this->session->verifyCsrfToken($csrfToken)) {
                    $this->session->setFlash('error', 'Invalid CSRF token');
                    $session = $this->session;
                    include __DIR__ . '/../../templates/setup.php';
                    return;
                }
                
                $username = $_POST['username'] ?? 'admin';
                $password = $_POST['password'] ?? DEFAULT_PASSWORD;
                $email = $_POST['email'] ?? '';
                
                if (empty($username) || empty($password)) {
                    $this->session->setFlash('error', 'Please enter username and password');
                    $session = $this->session;
                    include __DIR__ . '/../../templates/setup.php';
                    return;
                }
                
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                $db->insert('users', [
                    'username' => $username,
                    'password' => $hashedPassword,
                    'email' => $email
                ]);
                
                $this->session->setFlash('success', 'Admin account created successfully!');
                header('Location: /login');
                exit;
            }
            
            $session = $this->session;
            include __DIR__ . '/../../templates/setup.php';
        } catch (Exception $e) {
            die('Setup failed: ' . $e->getMessage());
        }
    }
}
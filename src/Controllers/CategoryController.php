<?php

require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class CategoryController {
    private $categoryModel;
    private $session;

    public function __construct() {
        $this->categoryModel = new Category();
        $this->session = new SessionHelper();
        
        $this->session->requireLogin();
    }

    public function index() {
        $userId = $this->session->getCurrentUserId();
        $categories = $this->categoryModel->findWithBookmarkCount($userId);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateCategoryData();
            
            if ($data) {
                try {
                    $this->categoryModel->create($data);
                    $this->session->setFlash('success', 'Category created successfully!');
                    header('Location: /categories');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to create category: ' . $e->getMessage());
                }
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateCategoryData();
            
            if ($data) {
                try {
                    $this->categoryModel->create($data);
                    $this->session->setFlash('success', 'Category created successfully!');
                    header('Location: /categories');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to create category: ' . $e->getMessage());
                }
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: /categories');
            exit;
        }
        
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            $this->session->setFlash('error', 'Category not found');
            header('Location: /categories');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateCategoryData();
            
            if ($data) {
                try {
                    $this->categoryModel->update($id, $data);
                    $this->session->setFlash('success', 'Category updated successfully!');
                    header('Location: /categories');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to update category: ' . $e->getMessage());
                }
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Location: /categories');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->categoryModel->delete($id);
                $this->session->setFlash('success', 'Category deleted successfully!');
                header('Location: /categories');
                exit;
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete category');
                header('Location: /categories');
                exit;
            }
        } else {
            header('Location: /categories');
            exit;
        }
    }

    private function validateCategoryData() {
        $data = [
            'name' => $_POST['name'] ?? '',
            'color' => $_POST['color'] ?? '#3B82F6',
            'icon' => $_POST['icon'] ?? null
        ];
        
        if (empty($data['name'])) {
            $this->session->setFlash('error', 'Category name is required');
            return false;
        }
        
        if (strlen($data['name']) > 50) {
            $this->session->setFlash('error', 'Category name must be less than 50 characters');
            return false;
        }
        
        return $data;
    }
}
<?php

require_once __DIR__ . '/../Models/Bookmark.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Tag.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Helpers/UrlHelper.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';

class BookmarkController {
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

    public function dashboard() {
        $userId = $this->session->getCurrentUserId();
        $stats = $this->bookmarkModel->getStats($userId);
        $recentBookmarks = $this->bookmarkModel->getRecentBookmarks($userId, 8);
        $popularBookmarks = $this->bookmarkModel->getPopularBookmarks($userId, 8);
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function index() {
        $userId = $this->session->getCurrentUserId();
        $filters = $this->getFilters();
        
        // Pagination settings
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $perPage = 12; // 12 bookmarks per page
        
        $bookmarks = $this->bookmarkModel->findWithPagination($userId, $filters, $page, $perPage);
        $totalBookmarks = $this->bookmarkModel->countTotal($userId, $filters);
        $categories = $this->categoryModel->findWithBookmarkCount($userId);
        $tags = $this->tagModel->getPopularTags($userId);
        
        // Calculate pagination data
        $totalPages = ceil($totalBookmarks / $perPage);
        $startRecord = ($page - 1) * $perPage + 1;
        $endRecord = min($page * $perPage, $totalBookmarks);
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function create() {
        $userId = $this->session->getCurrentUserId();
        $categories = $this->categoryModel->findAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateBookmarkData();
            
            if ($data) {
                try {
                    $this->bookmarkModel->create($data);
                    $this->session->setFlash('success', 'Bookmark created successfully!');
                    header('Location: /bookmarks');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to create bookmark: ' . $e->getMessage());
                }
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function edit() {
        $userId = $this->session->getCurrentUserId();
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: /bookmarks');
            exit;
        }
        
        $bookmark = $this->bookmarkModel->findById($id);
        
        if (!$bookmark || $bookmark['user_id'] != $userId) {
            $this->session->setFlash('error', 'Bookmark not found');
            header('Location: /bookmarks');
            exit;
        }
        
        $categories = $this->categoryModel->findAll();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateBookmarkData();
            
            if ($data) {
                try {
                    $data['user_id'] = $userId;
                    $this->bookmarkModel->update($id, $data);
                    $this->session->setFlash('success', 'Bookmark updated successfully!');
                    header('Location: /bookmarks');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Failed to update bookmark: ' . $e->getMessage());
                }
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /bookmarks');
            exit;
        }
        
        $userId = $this->session->getCurrentUserId();
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Location: /bookmarks');
            exit;
        }
        
        $data = $this->validateBookmarkData();
        
        if ($data) {
            try {
                $data['user_id'] = $userId;
                $this->bookmarkModel->update($id, $data);
                $this->session->setFlash('success', 'Bookmark updated successfully!');
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to update bookmark: ' . $e->getMessage());
            }
        }
        
        header('Location: /bookmarks');
        exit;
    }

    public function delete() {
        $userId = $this->session->getCurrentUserId();
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Location: /bookmarks');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->bookmarkModel->delete($id, $userId);
                $this->session->setFlash('success', 'Bookmark deleted successfully!');
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete bookmark');
            }
        } else {
            $bookmark = $this->bookmarkModel->findById($id);
            
            if (!$bookmark || $bookmark['user_id'] != $userId) {
                $this->session->setFlash('error', 'Bookmark not found');
                header('Location: /bookmarks');
                exit;
            }
            
            $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
            return;
        }
        
        header('Location: /bookmarks');
        exit;
    }

    public function search() {
        $userId = $this->session->getCurrentUserId();
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            header('Location: /bookmarks');
            exit;
        }
        
        $bookmarks = $this->bookmarkModel->findAll($userId, ['search' => $query]);
        $categories = $this->categoryModel->findWithBookmarkCount($userId);
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function apiIndex() {
        $userId = $this->session->getCurrentUserId();
        $filters = $this->getFilters();
        return $this->bookmarkModel->findAll($userId, $filters);
    }

    public function toggleFavorite() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /bookmarks');
            exit;
        }
        
        $userId = $this->session->getCurrentUserId();
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Location: /bookmarks');
            exit;
        }
        
        if ($this->bookmarkModel->toggleFavorite($id, $userId)) {
            $this->session->setFlash('success', 'Bookmark updated!');
        } else {
            $this->session->setFlash('error', 'Failed to update bookmark');
        }
        
        header('Location: /bookmarks');
        exit;
    }

    public function incrementVisit() {
        // This endpoint doesn't require authentication for public use
        $id = $_POST['id'] ?? null;
        
        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Missing ID']);
            exit;
        }
        
        $bookmark = $this->bookmarkModel->findById($id);
        if (!$bookmark) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Bookmark not found']);
            exit;
        }
        
        $this->bookmarkModel->incrementVisitCount($id);
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit;
    }

    private function validateBookmarkData() {
        $data = [
            'user_id' => $this->session->getCurrentUserId(),
            'url' => $_POST['url'] ?? '',
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            'is_favorite' => isset($_POST['is_favorite']) ? 1 : 0,
            'notes' => $_POST['notes'] ?? '',
            'tags' => []
        ];
        
        $tagsInput = $_POST['tags'] ?? '';
        if (!empty($tagsInput)) {
            $data['tags'] = array_map('trim', explode(',', $tagsInput));
        }
        
        if (empty($data['url'])) {
            $this->session->setFlash('error', 'URL is required');
            return false;
        }
        
        $data['url'] = UrlHelper::normalizeUrl($data['url']);
        if (!$data['url']) {
            $this->session->setFlash('error', 'Invalid URL');
            return false;
        }
        
        if (empty($data['title'])) {
            $data['title'] = UrlHelper::fetchTitle($data['url']) ?: 'Untitled';
        }
        
        $data['favicon'] = UrlHelper::getFaviconUrl($data['url']);
        
        return $data;
    }

    private function getFilters() {
        $filters = [];
        
        if (!empty($_GET['category'])) {
            $filters['category_id'] = (int)$_GET['category'];
        }
        
        if (!empty($_GET['tag'])) {
            $filters['tag'] = $_GET['tag'];
        }
        
        if (!empty($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        
        if (isset($_GET['favorite'])) {
            $filters['favorite'] = true;
        }
        
        if (!empty($_GET['sort'])) {
            $filters['sort'] = $_GET['sort'];
        }
        
        return $filters;
    }

    public function deleteAll() {
        $userId = $this->session->getCurrentUserId();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check if password is provided (from modal)
            $password = $_POST['password'] ?? '';
            
            if (!empty($password)) {
                // Verify password if provided
                if (!$this->userModel->verifyPassword($userId, $password)) {
                    $this->session->setFlash('error', 'Incorrect password');
                    header('Location: /bookmarks');
                    exit;
                }
            }
            
            try {
                $this->bookmarkModel->deleteAll($userId);
                $this->session->setFlash('success', 'All bookmarks have been deleted successfully');
            } catch (Exception $e) {
                $this->session->setFlash('error', 'Failed to delete bookmarks');
            }
            
            header('Location: /bookmarks');
            exit;
        }
        
        // Show confirmation page
        $totalBookmarks = $this->bookmarkModel->countTotal($userId);
        $session = $this->session;
        include __DIR__ . '/../../templates/bookmarks/delete-all.php';
    }
}
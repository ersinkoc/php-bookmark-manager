<?php

require_once __DIR__ . '/../Models/Bookmark.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Tag.php';
require_once __DIR__ . '/../Helpers/SessionHelper.php';
require_once __DIR__ . '/../Helpers/UrlHelper.php';

class ImportExportController {
    private $bookmarkModel;
    private $categoryModel;
    private $tagModel;
    private $session;

    public function __construct() {
        $this->bookmarkModel = new Bookmark();
        $this->categoryModel = new Category();
        $this->tagModel = new Tag();
        $this->session = new SessionHelper();
        
        $this->session->requireLogin();
    }

    public function import() {
        $userId = $this->session->getCurrentUserId();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['import_file']) && $_FILES['import_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['import_file']['tmp_name'];
                $fileType = pathinfo($_FILES['import_file']['name'], PATHINFO_EXTENSION);
                
                try {
                    switch ($fileType) {
                        case 'html':
                        case 'htm':
                            $imported = $this->importFromHtml($file, $userId);
                            break;
                        case 'json':
                            $imported = $this->importFromJson($file, $userId);
                            break;
                        default:
                            throw new Exception('Unsupported file format. Please use HTML or JSON.');
                    }
                    
                    $this->session->setFlash('success', "Successfully imported {$imported} bookmarks!");
                    header('Location: /bookmarks');
                    exit;
                } catch (Exception $e) {
                    $this->session->setFlash('error', 'Import failed: ' . $e->getMessage());
                }
            } else {
                $this->session->setFlash('error', 'Please select a file to import');
            }
        }
        
        $session = $this->session;
        include __DIR__ . '/../../templates/layout.php';
    }

    public function export() {
        $userId = $this->session->getCurrentUserId();
        $format = $_GET['format'] ?? 'json';
        
        $bookmarks = $this->bookmarkModel->findAll($userId);
        
        switch ($format) {
            case 'html':
                $this->exportHtml($bookmarks);
                break;
            case 'json':
                $this->exportJson($bookmarks);
                break;
            default:
                $this->session->setFlash('error', 'Unsupported export format');
                header('Location: /bookmarks');
                exit;
        }
    }

    private function importFromHtml($file, $userId) {
        $html = file_get_contents($file);
        $imported = 0;
        
        if (preg_match_all('/<a[^>]+href="([^"]*)"[^>]*>([^<]*)<\/a>/i', $html, $matches)) {
            for ($i = 0; $i < count($matches[0]); $i++) {
                $url = $matches[1][$i];
                $title = $matches[2][$i];
                
                if (empty($url) || empty($title)) continue;
                
                // Check if URL already exists
                $existing = $this->bookmarkModel->findByUrl($url, $userId);
                if ($existing) continue;
                
                try {
                    $this->bookmarkModel->create([
                        'user_id' => $userId,
                        'url' => $url,
                        'title' => $title,
                        'description' => '',
                        'favicon' => UrlHelper::getFaviconUrl($url),
                        'tags' => []
                    ]);
                    $imported++;
                } catch (Exception $e) {
                    // Continue with next bookmark
                }
            }
        }
        
        return $imported;
    }

    private function importFromJson($file, $userId) {
        $json = file_get_contents($file);
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new Exception('Invalid JSON file');
        }
        
        $imported = 0;
        
        foreach ($data as $item) {
            if (!isset($item['url']) || !isset($item['title'])) continue;
            
            // Check if URL already exists
            $existing = $this->bookmarkModel->findByUrl($item['url'], $userId);
            if ($existing) continue;
            
            try {
                $this->bookmarkModel->create([
                    'user_id' => $userId,
                    'url' => $item['url'],
                    'title' => $item['title'],
                    'description' => $item['description'] ?? '',
                    'favicon' => $item['favicon'] ?? UrlHelper::getFaviconUrl($item['url']),
                    'category_id' => $item['category_id'] ?? null,
                    'tags' => $item['tags'] ?? [],
                    'notes' => $item['notes'] ?? ''
                ]);
                $imported++;
            } catch (Exception $e) {
                // Continue with next bookmark
            }
        }
        
        return $imported;
    }

    private function exportHtml($bookmarks) {
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="bookmarks_export.html"');
        
        echo '<!DOCTYPE NETSCAPE-Bookmark-file-1>' . PHP_EOL;
        echo '<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=UTF-8">' . PHP_EOL;
        echo '<TITLE>Bookmarks Export</TITLE>' . PHP_EOL;
        echo '<H1>Bookmarks Export</H1>' . PHP_EOL;
        echo '<DL><p>' . PHP_EOL;
        
        foreach ($bookmarks as $bookmark) {
            echo '    <DT><A HREF="' . htmlspecialchars($bookmark['url']) . '"';
            if ($bookmark['description']) {
                echo ' DESCRIPTION="' . htmlspecialchars($bookmark['description']) . '"';
            }
            if ($bookmark['favicon']) {
                echo ' ICON_URI="' . htmlspecialchars($bookmark['favicon']) . '"';
            }
            echo '>' . htmlspecialchars($bookmark['title']) . '</A>' . PHP_EOL;
        }
        
        echo '</DL><p>' . PHP_EOL;
        exit;
    }

    private function exportJson($bookmarks) {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="bookmarks_export.json"');
        
        $exportData = [];
        foreach ($bookmarks as $bookmark) {
            $exportData[] = [
                'url' => $bookmark['url'],
                'title' => $bookmark['title'],
                'description' => $bookmark['description'] ?? '',
                'favicon' => $bookmark['favicon'] ?? '',
                'category' => $bookmark['category_name'] ?? null,
                'tags' => $bookmark['tags'] ?? [],
                'notes' => $bookmark['notes'] ?? '',
                'created_at' => $bookmark['created_at'],
                'updated_at' => $bookmark['updated_at']
            ];
        }
        
        echo json_encode($exportData, JSON_PRETTY_PRINT);
        exit;
    }
}
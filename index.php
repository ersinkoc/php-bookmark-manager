<?php
require_once __DIR__ . '/config/config.php';

// Check if system is installed - redirect to installer if not
if (!file_exists(__DIR__ . '/database/.installed') && !file_exists(__DIR__ . '/database/bookmarks.db')) {
    // Only allow install.php and static files
    $currentFile = basename($_SERVER['SCRIPT_NAME']);
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    
    // Allow install.php and static assets (CSS, JS, images)
    if ($currentFile !== 'install.php' && 
        $currentFile !== 'index.php' &&
        !preg_match('/\.(css|js|ico|png|jpg|jpeg|gif|svg|woff|woff2|ttf|eot|webmanifest)$/', $requestUri)) {
        
        // For all other requests, redirect to install
        header('Location: /install.php');
        exit;
    }
}

// Check database status before loading
$currentFile = basename($_SERVER['SCRIPT_NAME']);
if ($currentFile !== 'install.php') {
    // Check if we need to run database initialization
    require_once __DIR__ . '/config/config.php';
    
    $dbStatus = false;
    if (file_exists(__DIR__ . '/config/database.php')) {
        require_once __DIR__ . '/config/database.php';
        $dbStatus = autoInitDatabase();
    }
    
    // If database needs initialization but we're not on install page, redirect
    if ($dbStatus === 'needs_full_init' || $dbStatus === 'needs_migration') {
        header('Location: /install.php');
        exit;
    }
    
    require_once __DIR__ . '/src/Helpers/SessionHelper.php';
}

// Only start session and create session helper if not going to install page
if ($currentFile !== 'install.php') {
    session_start();
    $session = new SessionHelper();
}

$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Parse URL to get the path without query string
$parsed_url = parse_url($request_uri);
$path = $parsed_url['path'] ?? '';
$route = trim($path, '/');

// Serve static files from public directory (no authentication required)
if (strpos($path, '/css/') === 0 || strpos($path, '/js/') === 0 || strpos($path, '/favicons/') === 0 || 
    $path === '/favicon.ico' || $path === '/favicon-16x16.png' || $path === '/favicon-32x32.png' || 
    $path === '/apple-touch-icon.png' || $path === '/site.webmanifest' || 
    strpos($path, '/android-chrome-') !== false) {
    $file_path = __DIR__ . '/public' . $path;
    
    if (file_exists($file_path)) {
        // Get file extension for content type
        $extension = pathinfo($file_path, PATHINFO_EXTENSION);
        $content_types = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'ico' => 'image/x-icon',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'webmanifest' => 'application/manifest+json'
        ];
        
        $content_type = $content_types[$extension] ?? 'application/octet-stream';
        
        header('Content-Type: ' . $content_type);
        header('Cache-Control: public, max-age=3600');
        readfile($file_path);
        exit;
    }
}

// Handle install.php directly - but only if we're not in the middle of installation check
if (($route === 'install.php' || $route === 'install') && $currentFile !== 'install.php') {
    include __DIR__ . '/install.php';
    exit;
}

// Debug output (commented out)
// if (isset($_GET['debug'])) {
//     header('Content-Type: text/plain');
//     echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
//     echo "Parsed URI: " . $request_uri . "\n";
//     echo "Route: " . $route . "\n";
//     echo "Method: " . $request_method . "\n";
//     echo "Is API: " . ((strpos($route, 'api/') !== false || strpos($route, 'index.php/api/') !== false) ? 'Yes' : 'No') . "\n";
//     exit;
// }

// API endpoints - no authentication required
if (strpos($route, 'api/') !== false || strpos($route, 'index.php/api/') !== false || $route === 'bookmarks/increment-visit') {
    header('Content-Type: application/json');
    
    switch ($route) {
        case 'api/fetch-title':
        case 'index.php/api/fetch-title':
            if (isset($_GET['url'])) {
                $url = $_GET['url'];
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    require_once __DIR__ . '/src/Helpers/UrlHelper.php';
                    $title = UrlHelper::fetchTitle($url);
                    echo json_encode(['title' => $title]);
                } else {
                    echo json_encode(['error' => 'Invalid URL']);
                }
            } else {
                echo json_encode(['error' => 'URL parameter is required']);
            }
            exit;
            
        case 'api/fetch-description':
        case 'index.php/api/fetch-description':
            if (isset($_GET['url'])) {
                $url = $_GET['url'];
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    require_once __DIR__ . '/src/Helpers/UrlHelper.php';
                    $description = UrlHelper::fetchDescription($url);
                    echo json_encode(['description' => $description]);
                } else {
                    echo json_encode(['error' => 'Invalid URL']);
                }
            } else {
                echo json_encode(['error' => 'URL parameter is required']);
            }
            exit;
            
        case 'bookmarks/increment-visit':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                require_once __DIR__ . '/config/database.php';
                require_once __DIR__ . '/src/Models/Bookmark.php';
                
                $id = $_POST['id'] ?? null;
                
                if (!$id) {
                    echo json_encode(['success' => false, 'error' => 'Missing ID']);
                    exit;
                }
                
                $bookmarkModel = new Bookmark();
                $bookmark = $bookmarkModel->findById($id);
                
                if (!$bookmark) {
                    echo json_encode(['success' => false, 'error' => 'Bookmark not found']);
                    exit;
                }
                
                $bookmarkModel->incrementVisitCount($id);
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Method not allowed']);
            }
            exit;
            
        default:
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            exit;
    }
}

// Only check session if session object exists (not on install page)
if (isset($session) && !$session->isLoggedIn() && $route !== 'login' && $route !== 'logout' && $route !== 'setup' && $route !== 'bookmarks/increment-visit') {
    header('Location: /login');
    exit;
}

switch ($route) {
    case '':
    case 'dashboard':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->dashboard();
        break;
        
    case 'login':
        require_once __DIR__ . '/src/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'logout':
        require_once __DIR__ . '/src/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'setup':
        require_once __DIR__ . '/src/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->setup();
        break;
        
    case 'bookmarks':
        if ($request_method === 'GET') {
            require_once __DIR__ . '/src/Controllers/BookmarkController.php';
            $controller = new BookmarkController();
            $controller->index();
        } elseif ($request_method === 'POST') {
            require_once __DIR__ . '/src/Controllers/BookmarkController.php';
            $controller = new BookmarkController();
            $controller->create();
        }
        break;
        
    case 'bookmarks/create':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->create();
        break;
        
    case 'bookmarks/edit':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->edit();
        break;
        
    case 'bookmarks/update':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->update();
        break;
        
    case 'bookmarks/delete':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->delete();
        break;
        
          
    case 'bookmarks/search':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->search();
        break;
        
    case 'categories':
        require_once __DIR__ . '/src/Controllers/CategoryController.php';
        $controller = new CategoryController();
        $controller->index();
        break;
        
    case 'categories/create':
        require_once __DIR__ . '/src/Controllers/CategoryController.php';
        $controller = new CategoryController();
        $controller->create();
        break;
        
    case 'categories/delete':
        require_once __DIR__ . '/src/Controllers/CategoryController.php';
        $controller = new CategoryController();
        $controller->delete();
        break;
        
    case 'api/bookmarks':
        header('Content-Type: application/json');
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        echo json_encode($controller->apiIndex());
        break;
        
    case 'import':
        require_once __DIR__ . '/src/Controllers/ImportExportController.php';
        $controller = new ImportExportController();
        $controller->import();
        break;
        
    case 'export':
        require_once __DIR__ . '/src/Controllers/ImportExportController.php';
        $controller = new ImportExportController();
        $controller->export();
        break;
        
    case 'bookmarks/toggle-favorite':
        require_once __DIR__ . '/src/Controllers/BookmarkController.php';
        $controller = new BookmarkController();
        $controller->toggleFavorite();
        break;
        
    // Settings routes
    case 'settings':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->index();
        break;
        
    case 'settings/profile':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->profile();
        break;
        
    case 'settings/password':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->password();
        break;
        
    case 'settings/data':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->data();
        break;
        
    case 'settings/export-bookmarks':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->exportBookmarks();
        break;
        
    case 'settings/delete-all-bookmarks':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->deleteAllBookmarks();
        break;
        
    case 'settings/delete-account':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->deleteAccount();
        break;
        
    case 'settings/users':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->users();
        break;
        
    case 'settings/edit-user':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->editUser();
        break;
        
    case 'settings/delete-user':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->deleteUser();
        break;
        
    case 'settings/create-user':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->createUser();
        break;
        
    case 'settings/change-user-password':
        require_once __DIR__ . '/src/Controllers/SettingsController.php';
        $controller = new SettingsController();
        $controller->changeUserPassword();
        break;
        
    default:
        http_response_code(404);
        include __DIR__ . '/templates/404.php';
        break;
}
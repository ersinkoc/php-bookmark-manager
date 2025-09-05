<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/modern.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-in': 'slideIn 0.3s ease-out'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideIn: {
                            '0%': { transform: 'translateY(-10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="modern-bg transition-colors duration-200" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <!-- Modern Navigation -->
    <nav class="modern-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/dashboard" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-bookmark text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold text-gradient"><?php echo SITE_NAME; ?></span>
                    </a>
                    
                    <div class="hidden md:ml-8 md:flex md:space-x-1">
                        <a href="/dashboard" class="modern-nav-link">
                            <i class="fas fa-home mr-2"></i> Dashboard
                        </a>
                        <a href="/bookmarks" class="modern-nav-link">
                            <i class="fas fa-bookmarks mr-2"></i> Bookmarks
                        </a>
                        <a href="/categories" class="modern-nav-link">
                            <i class="fas fa-folder mr-2"></i> Categories
                        </a>
                        <a href="/import" class="modern-nav-link">
                            <i class="fas fa-file-import mr-2"></i> Import
                        </a>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <!-- Quick Add Button -->
                    <button onclick="window.location.href='/bookmarks/create'" class="modern-btn modern-btn-primary">
                        <i class="fas fa-plus"></i>
                        <span class="hidden sm:inline">Add Bookmark</span>
                    </button>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="modern-btn modern-btn-secondary p-2">
                        <i x-show="!darkMode" class="fas fa-moon"></i>
                        <i x-show="darkMode" class="fas fa-sun"></i>
                    </button>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="modern-btn modern-btn-secondary">
                            <i class="fas fa-user-circle"></i>
                            <span class="hidden md:block ml-2"><?php echo htmlspecialchars($session->getCurrentUsername()); ?></span>
                            <i class="fas fa-chevron-down text-xs ml-1"></i>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 modern-card glass">
                            <a href="/settings" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">
                                <i class="fas fa-cog mr-2"></i> Settings
                            </a>
                            <?php if ($session->getCurrentUsername() === 'admin'): ?>
                            <a href="/settings/users" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">
                                <i class="fas fa-users mr-2"></i> User Management
                            </a>
                            <?php endif; ?>
                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                            <a href="/logout" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Modern Flash Messages -->
    <?php if ($flash = $session->getFlash()): ?>
        <div class="fixed top-4 right-4 z-50 fade-in">
            <div class="modern-alert modern-alert-<?php echo $flash['type'] === 'error' ? 'error' : 'success'; ?> modern-card glass">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-<?php echo $flash['type'] === 'error' ? 'exclamation-triangle' : 'check-circle'; ?> mr-3"></i>
                        <span class="font-medium"><?php echo htmlspecialchars($flash['message']); ?></span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 hover:opacity-70 transition-opacity">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Modern Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="fade-in">
        <?php
        $currentRoute = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        
        switch ($currentRoute) {
            case '':
            case 'dashboard':
                include __DIR__ . '/dashboard.php';
                break;
            case 'bookmarks':
                include __DIR__ . '/bookmarks/index.php';
                break;
            case 'bookmarks/create':
                include __DIR__ . '/bookmarks/create.php';
                break;
            case 'bookmarks/edit':
                include __DIR__ . '/bookmarks/edit.php';
                break;
            case 'bookmarks/delete':
                include __DIR__ . '/bookmarks/delete.php';
                break;
            case 'categories':
                include __DIR__ . '/categories/index.php';
                break;
            case 'import':
                include __DIR__ . '/import.php';
                break;
            case 'settings':
                include __DIR__ . '/settings/index.php';
                break;
            case 'settings/profile':
                include __DIR__ . '/settings/profile.php';
                break;
            case 'settings/password':
                include __DIR__ . '/settings/password.php';
                break;
            case 'settings/data':
                include __DIR__ . '/settings/data.php';
                break;
            case 'settings/delete-all-bookmarks':
                include __DIR__ . '/settings/delete-all.php';
                break;
            case 'settings/delete-account':
                include __DIR__ . '/settings/delete-account.php';
                break;
            case 'settings/users':
                include __DIR__ . '/settings/users.php';
                break;
            case 'settings/edit-user':
                include __DIR__ . '/settings/edit-user.php';
                break;
            case 'settings/create-user':
                include __DIR__ . '/settings/create-user.php';
                break;
            case 'settings/change-user-password':
                include __DIR__ . '/settings/change-user-password.php';
                break;
            default:
                echo '<div class="text-center py-12"><h1 class="text-2xl font-bold text-gray-900 dark:text-white">Page not found</h1></div>';
        }
        ?>
        </div>
    </main>

    <!-- JavaScript -->
    <script>
        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.fixed.top-4.right-4');
            flashMessages.forEach(msg => msg.remove());
        }, 5000);

        // Bookmarklet for quick adding
        function createBookmarklet() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            const bookmarkletUrl = `<?php echo SITE_URL; ?>/bookmarks/create?url=${url}&title=${title}`;
            window.open(bookmarkletUrl, '_blank');
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'k':
                        e.preventDefault();
                        document.querySelector('input[type="search"]')?.focus();
                        break;
                    case 'n':
                        e.preventDefault();
                        window.location.href = '/bookmarks/create';
                        break;
                }
            }
        });
    </script>

  <!-- Delete Modal Component -->
    <?php include __DIR__ . '/components/delete-modal.php'; ?>
  </body>
</html>
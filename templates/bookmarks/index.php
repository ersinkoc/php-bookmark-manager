<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Bookmarks</h1>
            <p class="modern-subtitle">Manage your saved links</p>
        </div>
        <div class="flex items-center space-x-2">
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="modern-btn modern-btn-secondary p-2" title="Export">
                    <i class="fas fa-download"></i>
                </button>
                <div x-show="open" @click.away="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 modern-card glass z-50">
                    <a href="/export?format=json" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">
                        <i class="fas fa-file-code mr-2"></i> Export as JSON
                    </a>
                    <a href="/export?format=html" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md transition-colors">
                        <i class="fas fa-file-code mr-2"></i> Export as HTML
                    </a>
                </div>
            </div>
            <a href="/import" class="modern-btn modern-btn-secondary p-2" title="Import">
                <i class="fas fa-upload"></i>
            </a>
                <button onclick="window.location.href='/bookmarks/create'" class="modern-btn modern-btn-primary px-3">
                <i class="fas fa-plus mr-1"></i>
                <span class="hidden sm:inline">Add</span>
            </button>
        </div>
    </div>

    <!-- Modern Search and Filters -->
    <div class="modern-card">
        <form method="GET" action="/bookmarks" class="flex flex-col lg:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <div class="relative">
                    <input type="search" name="search" placeholder="Search bookmarks..." 
                           class="modern-input pl-12"
                           value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="flex flex-wrap gap-2">
                <select name="category" class="modern-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo (($_GET['category'] ?? '') == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <select name="sort" class="modern-select">
                    <option value="date_desc" <?php echo (($_GET['sort'] ?? '') == 'date_desc') ? 'selected' : ''; ?>>Newest First</option>
                    <option value="date_asc" <?php echo (($_GET['sort'] ?? '') == 'date_asc') ? 'selected' : ''; ?>>Oldest First</option>
                    <option value="title" <?php echo (($_GET['sort'] ?? '') == 'title') ? 'selected' : ''; ?>>Title A-Z</option>
                    <option value="visits" <?php echo (($_GET['sort'] ?? '') == 'visits') ? 'selected' : ''; ?>>Most Visited</option>
                </select>
                
                <label class="modern-btn modern-btn-secondary cursor-pointer">
                    <input type="checkbox" name="favorite" value="1" <?php echo !empty($_GET['favorite']) ? 'checked' : ''; ?> class="mr-2">
                    <span>Favorites Only</span>
                </label>
                
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-filter"></i>
                    <span class="hidden sm:inline">Filter</span>
                </button>
                
                <a href="/bookmarks" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times"></i>
                    <span class="hidden sm:inline">Clear</span>
                </a>
            </div>
        </form>
        
        <!-- Active Filters -->
        <div class="mt-4 flex flex-wrap gap-2">
            <?php if (!empty($_GET['search'])): ?>
                <span class="modern-badge modern-badge-primary">
                    Search: <?php echo htmlspecialchars($_GET['search']); ?>
                    <a href="?<?php echo http_build_query(array_diff_key($_GET, ['search' => ''])); ?>" class="ml-2 hover:text-white">×</a>
                </span>
            <?php endif; ?>
            
            <?php if (!empty($_GET['category'])): ?>
                <span class="modern-badge modern-badge-primary">
                    Category: <?php echo htmlspecialchars($categories[array_search($_GET['category'], array_column($categories, 'id'))]['name'] ?? ''); ?>
                    <a href="?<?php echo http_build_query(array_diff_key($_GET, ['category' => ''])); ?>" class="ml-2 hover:text-white">×</a>
                </span>
            <?php endif; ?>
            
            <?php if (!empty($_GET['tag'])): ?>
                <span class="modern-badge modern-badge-primary">
                    Tag: <?php echo htmlspecialchars($_GET['tag']); ?>
                    <a href="?<?php echo http_build_query(array_diff_key($_GET, ['tag' => ''])); ?>" class="ml-2 hover:text-white">×</a>
                </span>
            <?php endif; ?>
            
            <?php if (!empty($_GET['favorite'])): ?>
                <span class="modern-badge modern-badge-primary">
                    Favorites Only
                    <a href="?<?php echo http_build_query(array_diff_key($_GET, ['favorite' => ''])); ?>" class="ml-2 hover:text-white">×</a>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tags Cloud -->
    <?php if (!empty($tags)): ?>
        <div class="modern-card">
            <h3 class="modern-section-title mb-4">Popular Tags</h3>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag): ?>
                    <a href="?tag=<?php echo urlencode($tag['name']); ?>" class="modern-badge hover:bg-gradient-to-r hover:from-green-500 hover:to-emerald-600 hover:text-white transition-all duration-300">
                        <i class="fas fa-tag mr-1"></i>
                        <?php echo htmlspecialchars($tag['name']); ?>
                        <span class="ml-1 opacity-70"><?php echo $tag['count']; ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Modern Bookmarks Grid -->
    <div class="modern-grid">
        <?php if (empty($bookmarks)): ?>
            <div class="modern-card text-center py-12 col-span-full">
                <i class="fas fa-bookmark text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No bookmarks found</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Start by adding your first bookmark!</p>
                <button onclick="window.location.href='/bookmarks/create'" class="modern-btn modern-btn-primary">
                    <i class="fas fa-plus mr-2"></i> Add Bookmark
                </button>
            </div>
        <?php else: ?>
            <?php foreach ($bookmarks as $bookmark): ?>
                <div class="modern-card hover:shadow-xl transition-all duration-300 group">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-start space-x-3 flex-1">
                                <img src="<?php echo htmlspecialchars($bookmark['favicon']); ?>" alt="" class="w-10 h-10 rounded-lg shadow-sm mt-1" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iNCIgZmlsbD0iI0Y1RjVGNSIvPgo8cGF0aCBkPSJNMTIgMTJIMjBWMjBIMTIxMloiIGZpbGw9IiM5Q0EzQUYiLz4KPC9zdmc+'">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 dark:text-white truncate"><?php echo htmlspecialchars($bookmark['title']); ?></h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate"><?php echo htmlspecialchars(UrlHelper::shortenUrl($bookmark['url'], 40)); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 ml-2">
                                <?php if ($bookmark['is_favorite']): ?>
                                    <i class="fas fa-star text-yellow-500"></i>
                                <?php endif; ?>
                                <button onclick="window.open('<?php echo htmlspecialchars($bookmark['url']); ?>', '_blank'); incrementVisit(<?php echo $bookmark['id']; ?>)" class="text-blue-600 hover:text-blue-800 p-2 hover:bg-blue-50 dark:hover:bg-blue-900 rounded-lg transition-colors">
                                    <i class="fas fa-external-link-alt"></i>
                                </button>
                            </div>
                        </div>
                        
                        <?php if ($bookmark['description']): ?>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4 line-clamp-2">
                                <?php echo htmlspecialchars($bookmark['description']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($bookmark['tags'])): ?>
                            <div class="flex flex-wrap gap-1 mb-4">
                                <?php foreach ($bookmark['tags'] as $tag): ?>
                                    <a href="?tag=<?php echo urlencode($tag); ?>" class="modern-badge text-xs hover:bg-gradient-to-r hover:from-indigo-500 hover:to-purple-600 hover:text-white transition-all duration-300">
                                        <?php echo htmlspecialchars($tag); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($bookmark['category_name']): ?>
                            <div class="flex items-center mb-4">
                                <div class="w-3 h-3 rounded-full mr-2 shadow-sm" style="background-color: <?php echo htmlspecialchars($bookmark['category_color']); ?>"></div>
                                <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($bookmark['category_name']); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mb-4">
                            <span class="modern-badge">
                                <i class="fas fa-eye mr-1"></i> <?php echo $bookmark['visit_count']; ?>
                            </span>
                            <span class="modern-badge">
                                <i class="fas fa-calendar mr-1"></i> <?php echo date('M j, Y', strtotime($bookmark['created_at'])); ?>
                            </span>
                        </div>
                        
                        <div class="flex items-center space-x-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="/bookmarks/edit?id=<?php echo $bookmark['id']; ?>" class="modern-btn modern-btn-secondary p-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" onclick="deleteModal.show('Delete Bookmark', 'Are you sure you want to delete this bookmark?', '/bookmarks/delete', <?php echo $bookmark['id']; ?>, 'Bookmark')" class="modern-btn modern-btn-danger p-2" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
    
    <!-- Modern Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="modern-card mt-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    Showing <?php echo $startRecord; ?> to <?php echo $endRecord; ?> of <?php echo $totalBookmarks; ?> bookmarks
                </div>
                
                <div class="flex items-center space-x-2">
                    <!-- Previous Button -->
                    <?php if ($page > 1): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" 
                           class="modern-btn modern-btn-secondary px-3 py-2">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php else: ?>
                        <button class="modern-btn modern-btn-secondary px-3 py-2 opacity-50 cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    <?php endif; ?>
                    
                    <!-- Page Numbers -->
                    <div class="flex items-center space-x-1">
                        <?php 
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        if ($startPage > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>" 
                               class="modern-btn modern-btn-secondary px-3 py-2">1</a>
                            <?php if ($startPage > 2): ?>
                                <span class="px-2 text-gray-500">...</span>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <?php if ($i == $page): ?>
                                <button class="modern-btn modern-btn-primary px-3 py-2"><?php echo $i; ?></button>
                            <?php else: ?>
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                                   class="modern-btn modern-btn-secondary px-3 py-2 hover:bg-indigo-50 dark:hover:bg-indigo-900"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?>
                                <span class="px-2 text-gray-500">...</span>
                            <?php endif; ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $totalPages])); ?>" 
                               class="modern-btn modern-btn-secondary px-3 py-2"><?php echo $totalPages; ?></a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Next Button -->
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" 
                           class="modern-btn modern-btn-secondary px-3 py-2">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <button class="modern-btn modern-btn-secondary px-3 py-2 opacity-50 cursor-not-allowed" disabled>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function incrementVisit(bookmarkId) {
    fetch('/bookmarks/increment-visit', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + bookmarkId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Visit count incremented for bookmark ' + bookmarkId);
        }
    })
    .catch(error => {
        console.error('Error incrementing visit count:', error);
    });
}
</script>
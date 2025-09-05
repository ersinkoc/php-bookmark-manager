<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Dashboard</h1>
            <p class="modern-subtitle">Welcome back, <?php echo htmlspecialchars($session->getCurrentUsername()); ?>!</p>
        </div>
        <button onclick="window.location.href='/bookmarks/create'" class="modern-btn modern-btn-primary">
            <i class="fas fa-plus"></i>
            <span>Add Bookmark</span>
        </button>
    </div>

    <!-- Modern Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="modern-stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Bookmarks</p>
                    <p class="text-3xl font-bold text-gradient mt-1"><?php echo $stats['total']; ?></p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-bookmark text-white text-lg"></i>
                </div>
            </div>
        </div>

        <div class="modern-stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Favorites</p>
                    <p class="text-3xl font-bold text-gradient mt-1"><?php echo $stats['favorites']; ?></p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-star text-white text-lg"></i>
                </div>
            </div>
        </div>

        <div class="modern-stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Recent (7 days)</p>
                    <p class="text-3xl font-bold text-gradient mt-1"><?php echo $stats['recent']; ?></p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
        </div>

        <div class="modern-stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Categories</p>
                    <p class="text-3xl font-bold text-gradient mt-1"><?php echo count($stats['by_category']); ?></p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-folder text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Bookmarks -->
        <div class="modern-card">
            <div class="flex items-center justify-between mb-6">
                <h2 class="modern-section-title">
                    <i class="fas fa-clock mr-2 text-blue-500"></i> Recent Bookmarks
                </h2>
                <a href="/bookmarks?sort=date_desc" class="modern-badge modern-badge-primary">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div>
                <?php if (empty($recentBookmarks)): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-bookmark text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400 mb-3">No bookmarks yet</p>
                        <a href="/bookmarks/create" class="modern-btn modern-btn-primary text-sm">
                            <i class="fas fa-plus mr-1"></i> Add Your First
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentBookmarks as $bookmark): ?>
                            <div class="modern-card p-3 hover:shadow-lg transition-all duration-300">
                                <div class="flex items-center space-x-3">
                                    <img src="<?php echo htmlspecialchars($bookmark['favicon']); ?>" alt="" class="w-8 h-8 rounded-lg shadow-sm" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iNCIgZmlsbD0iI0Y1RjVGNSIvPgo8cGF0aCBkPSJNMTIgMTJIMjBWMjBIMTIxMloiIGZpbGw9IiM5Q0EzQUYiLz4KPC9zdmc+'">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-medium text-gray-900 dark:text-white text-sm truncate"><?php echo htmlspecialchars($bookmark['title']); ?></h3>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate"><?php echo htmlspecialchars(UrlHelper::shortenUrl($bookmark['url'], 25)); ?></p>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <?php if ($bookmark['is_favorite']): ?>
                                            <i class="fas fa-star text-yellow-500 text-xs"></i>
                                        <?php endif; ?>
                                        <span class="text-xs text-gray-400"><?php echo date('M j', strtotime($bookmark['created_at'])); ?></span>
                                        <a href="<?php echo htmlspecialchars($bookmark['url']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 p-1 hover:bg-blue-50 dark:hover:bg-blue-900 rounded transition-colors" onclick="incrementVisit(<?php echo $bookmark['id']; ?>)">
                                            <i class="fas fa-external-link-alt text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Popular Bookmarks -->
        <div class="modern-card">
            <div class="flex items-center justify-between mb-6">
                <h2 class="modern-section-title">
                    <i class="fas fa-fire mr-2 text-orange-500"></i> Popular Bookmarks
                </h2>
                <a href="/bookmarks?sort=visits" class="modern-badge modern-badge-primary">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div>
                <?php if (empty($popularBookmarks)): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-fire text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400">No popular bookmarks yet</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($popularBookmarks as $bookmark): ?>
                            <div class="modern-card p-3 hover:shadow-lg transition-all duration-300">
                                <div class="flex items-center space-x-3">
                                    <img src="<?php echo htmlspecialchars($bookmark['favicon']); ?>" alt="" class="w-8 h-8 rounded-lg shadow-sm" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iNCIgZmlsbD0iI0Y1RjVGNSIvPgo8cGF0aCBkPSJNMTIgMTJIMjBWMjBIMTIxMloiIGZpbGw9IiM5Q0EzQUYiLz4KPC9zdmc+'">
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-medium text-gray-900 dark:text-white text-sm truncate"><?php echo htmlspecialchars($bookmark['title']); ?></h3>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate"><?php echo htmlspecialchars(UrlHelper::shortenUrl($bookmark['url'], 25)); ?></p>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <?php if ($bookmark['is_favorite']): ?>
                                            <i class="fas fa-star text-yellow-500 text-xs"></i>
                                        <?php endif; ?>
                                        <span class="text-xs text-gray-400">
                                            <i class="fas fa-eye mr-1"></i><?php echo $bookmark['visit_count']; ?>
                                        </span>
                                        <a href="<?php echo htmlspecialchars($bookmark['url']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 p-1 hover:bg-blue-50 dark:hover:bg-blue-900 rounded transition-colors" onclick="incrementVisit(<?php echo $bookmark['id']; ?>)">
                                            <i class="fas fa-external-link-alt text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="modern-card">
        <div class="flex items-center justify-between mb-6">
            <h2 class="modern-section-title">
                <i class="fas fa-folder mr-2 text-purple-500"></i> Categories
            </h2>
            <a href="/categories" class="modern-badge modern-badge-primary">
                Manage <i class="fas fa-cog ml-1"></i>
            </a>
        </div>
        <div>
            <?php if (empty($stats['by_category'])): ?>
                <div class="text-center py-8">
                    <i class="fas fa-folder text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                    <p class="text-gray-500 dark:text-gray-400">No categories found</p>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($stats['by_category'] as $category): ?>
                        <div class="modern-card p-4 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-4 h-4 rounded-full shadow-sm" style="background-color: <?php echo htmlspecialchars($category['color']); ?>"></div>
                                    <span class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($category['name']); ?></span>
                                </div>
                                <span class="modern-badge"><?php echo $category['count']; ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

    <!-- Popular Tags -->
    <?php if (!empty($stats['popular_tags'])): ?>
        <div class="modern-card mt-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="modern-section-title">Popular Tags</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <?php foreach ($stats['popular_tags'] as $tag): ?>
                    <a href="/bookmarks?tag=<?php echo urlencode($tag['name']); ?>" class="modern-badge hover:bg-gradient-to-r hover:from-indigo-500 hover:to-purple-600 hover:text-white transition-all duration-300">
                        <i class="fas fa-tag mr-1"></i>
                        <?php echo htmlspecialchars($tag['name']); ?>
                        <span class="ml-1 opacity-70"><?php echo $tag['count']; ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="modern-card mt-6">
        <h2 class="modern-section-title mb-6">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/bookmarks/create" class="modern-card p-6 text-center hover:shadow-lg transition-all duration-300 group">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-plus text-white text-lg"></i>
                </div>
                <span class="font-medium text-gray-900 dark:text-white">Add Bookmark</span>
            </a>
            
            <a href="/bookmarks" class="modern-card p-6 text-center hover:shadow-lg transition-all duration-300 group">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-list text-white text-lg"></i>
                </div>
                <span class="font-medium text-gray-900 dark:text-white">View All</span>
            </a>
            
            <a href="/categories" class="modern-card p-6 text-center hover:shadow-lg transition-all duration-300 group">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-folder text-white text-lg"></i>
                </div>
                <span class="font-medium text-gray-900 dark:text-white">Categories</span>
            </a>
        </div>
        
        <div class="mt-6 modern-card p-6 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900 dark:to-purple-900">
            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bookmarklet</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Drag this button to your bookmarks bar for quick adding:</p>
            <a href="javascript:(function(){window.open('<?php echo SITE_URL; ?>/bookmarks/create?url='+encodeURIComponent(window.location.href)+'&title='+encodeURIComponent(document.title),'_blank');})();" class="modern-btn modern-btn-primary">
                <i class="fas fa-bookmark mr-2"></i> Add to <?php echo SITE_NAME; ?>
            </a>
        </div>
    </div>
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
<div class="max-w-md mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 dark:bg-red-900 rounded-full mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400"></i>
            </div>
            
            <h2 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-2">Delete Bookmark</h2>
            <p class="text-gray-600 dark:text-gray-400 text-center mb-6">
                Are you sure you want to delete this bookmark? This action cannot be undone.
            </p>
            
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                <div class="flex items-center space-x-3">
                    <img src="<?php echo htmlspecialchars($bookmark['favicon']); ?>" alt="" class="w-8 h-8 rounded" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIiByeD0iNCIgZmlsbD0iI0Y1RjVGNSIvPgo8cGF0aCBkPSJNMTIgMTJIMjBWMjBIMTIxMloiIGZpbGw9IiM5Q0EzQUYiLz4KPC9zdmc+'">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm font-medium text-gray-900 dark:text-white truncate"><?php echo htmlspecialchars($bookmark['title']); ?></h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate"><?php echo htmlspecialchars(UrlHelper::shortenUrl($bookmark['url'], 30)); ?></p>
                    </div>
                </div>
            </div>
            
            <form method="POST" class="flex space-x-4">
                <a href="/bookmarks" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors text-center">
                    Cancel
                </a>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-trash mr-2"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>
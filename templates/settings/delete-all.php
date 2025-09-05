<div class="max-w-2xl mx-auto">
    <div class="modern-card">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-3xl"></i>
            </div>
            <h1 class="modern-title text-red-600 dark:text-red-400">Delete All Bookmarks</h1>
            <p class="modern-subtitle">This action cannot be undone</p>
        </div>
        
        <div class="modern-card p-6 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 mb-6">
            <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 mb-2">⚠️ Permanent Action</h3>
            <p class="text-red-700 dark:text-red-300">
                You are about to delete all your bookmarks permanently. This action will:
            </p>
            <ul class="mt-3 space-y-1 text-red-600 dark:text-red-400">
                <li>• Delete all <?php echo $totalBookmarks ?? 0; ?> bookmarks</li>
                <li>• Remove all tags associated with your bookmarks</li>
                <li>• This action cannot be undone</li>
            </ul>
        </div>
        
        <form method="POST" action="/settings/delete-all-bookmarks" class="space-y-6">
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Enter your password to confirm <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required
                           class="modern-input pl-12"
                           placeholder="Enter your password">
                    <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    This is required to prevent accidental deletion
                </p>
            </div>
            
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="/settings/data" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-danger"
                        onclick="return confirm('Are you absolutely sure you want to delete ALL your bookmarks? This cannot be undone.')">
                    <i class="fas fa-trash mr-2"></i> Delete All Bookmarks
                </button>
            </div>
        </form>
    </div>
</div>
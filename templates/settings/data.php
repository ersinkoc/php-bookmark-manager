<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Data Management</h1>
            <p class="modern-subtitle">Export, import, or manage your data</p>
        </div>
        <a href="/settings" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Settings
        </a>
    </div>

    <!-- Data Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="modern-card text-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-bookmark text-white text-lg"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo $stats['total']; ?></h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">Total Bookmarks</p>
        </div>

        <div class="modern-card text-center">
            <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-star text-white text-lg"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo $stats['favorites']; ?></h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">Favorites</p>
        </div>

        <div class="modern-card text-center">
            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-folder text-white text-lg"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo count($stats['by_category']); ?></h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">Categories</p>
        </div>

        <div class="modern-card text-center">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-tags text-white text-lg"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo count($stats['popular_tags']); ?></h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">Tags</p>
        </div>
    </div>

    <!-- Export Section -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-download mr-2 text-green-500"></i> Export Data
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6">Download your bookmarks in various formats for backup or migration.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="/settings/export-bookmarks?format=json" class="modern-card p-6 text-center hover:shadow-lg transition-all duration-300 group">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-file-code text-white text-lg"></i>
                </div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Export as JSON</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Machine-readable format for developers</p>
            </a>
            
            <a href="/settings/export-bookmarks?format=html" class="modern-card p-6 text-center hover:shadow-lg transition-all duration-300 group">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                    <i class="fas fa-file-alt text-white text-lg"></i>
                </div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Export as HTML</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Human-readable format for viewing</p>
            </a>
        </div>
    </div>

    <!-- Import Section -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-upload mr-2 text-blue-500"></i> Import Data
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6">Import bookmarks from other bookmark managers or backup files.</p>
        
        <div class="text-center py-8">
            <i class="fas fa-file-import text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
            <p class="text-gray-500 dark:text-gray-400 mb-4">Import functionality coming soon!</p>
            <a href="/import" class="modern-btn modern-btn-secondary">
                <i class="fas fa-upload mr-2"></i> Basic Import
            </a>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-exclamation-triangle mr-2 text-red-500"></i> Danger Zone
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-6">These actions are permanent and cannot be undone.</p>
        
        <div class="space-y-4">
            <div class="modern-card p-6 border-red-200 dark:border-red-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-xl flex items-center justify-center">
                            <i class="fas fa-trash-alt text-red-600 dark:text-red-400 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete All Bookmarks</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Permanently delete all your bookmarks and tags</p>
                        </div>
                    </div>
                    <button onclick="deleteModal.show('Delete All Bookmarks', 'Are you sure you want to delete ALL bookmarks? This action cannot be undone.', '/settings/delete-all-bookmarks', null, 'All Bookmarks', true)" class="modern-btn modern-btn-danger">
                        <i class="fas fa-trash mr-2"></i> Delete All
                    </button>
                </div>
            </div>
            
            <div class="modern-card p-6 border-red-200 dark:border-red-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-slash text-red-600 dark:text-red-400 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Delete Account</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Permanently delete your account and all data</p>
                        </div>
                    </div>
                    <?php if (!$session->getCurrentUsername() || $session->getCurrentUsername() !== 'admin'): ?>
                    <button onclick="deleteModal.show('Delete Account', 'Are you sure you want to delete your account? This will permanently delete all your data and cannot be undone.', '/settings/delete-account', null, 'Account', true)" class="modern-btn modern-btn-danger">
                        <i class="fas fa-user-slash mr-2"></i> Delete Account
                    </button>
                    <?php else: ?>
                    <button disabled class="modern-btn modern-btn-secondary opacity-50 cursor-not-allowed" title="Admin account cannot be deleted">
                        <i class="fas fa-shield-alt mr-2"></i> Admin Account
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Settings</h1>
            <p class="modern-subtitle">Manage your account and preferences</p>
        </div>
    </div>

    <!-- Settings Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Profile Settings -->
        <a href="/settings/profile" class="modern-card hover:shadow-xl transition-all duration-300 group">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Profile Settings</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Update your username, email, and profile information</p>
                <div class="mt-4 flex items-center text-blue-600 group-hover:text-blue-800">
                    <span class="text-sm font-medium">Manage Profile</span>
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </div>
        </a>

        <!-- Password Settings -->
        <a href="/settings/password" class="modern-card hover:shadow-xl transition-all duration-300 group">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-lock text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Password</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Change your account password</p>
                <div class="mt-4 flex items-center text-green-600 group-hover:text-green-800">
                    <span class="text-sm font-medium">Change Password</span>
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </div>
        </a>

        <!-- Data Management -->
        <a href="/settings/data" class="modern-card hover:shadow-xl transition-all duration-300 group">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas fa-database text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Data Management</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Export, import, or delete your data</p>
                <div class="mt-4 flex items-center text-purple-600 group-hover:text-purple-800">
                    <span class="text-sm font-medium">Manage Data</span>
                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                </div>
            </div>
        </a>

        <!-- Appearance -->
        <div class="modern-card">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-palette text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Appearance</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Customize the look and feel</p>
                
                <div class="space-y-3">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" x-model="darkMode" class="w-4 h-4 text-indigo-600 rounded focus:ring-indigo-500">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Dark Mode</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="modern-card">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-bar text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Statistics</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Total Bookmarks</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo $stats['total']; ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Favorites</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo $stats['favorites']; ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">Categories</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo count($stats['by_category']); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- About -->
        <div class="modern-card">
            <div class="p-6">
                <div class="w-12 h-12 bg-gradient-to-br from-gray-500 to-gray-600 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-info-circle text-white text-lg"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">About</h3>
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                    <div><strong>Version:</strong> 1.0.0</div>
                    <div><strong>PHP:</strong> <?php echo phpversion(); ?></div>
                    <div><strong>Database:</strong> SQLite</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Edit User</h1>
            <p class="modern-subtitle">Update user information</p>
        </div>
        <a href="/settings/users" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <!-- Edit User Form -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-user-edit mr-2 text-blue-500"></i> User Information
        </h2>
        
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($editUser['username']); ?>" required
                           class="modern-input"
                           placeholder="Username">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">3-20 characters, letters, numbers, and underscores only</p>
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($editUser['email'] ?? ''); ?>"
                           class="modern-input"
                           placeholder="Email address">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="/settings/users" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-save mr-2"></i> Update User
                </button>
            </div>
        </form>
    </div>

    <!-- User Stats -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-chart-bar mr-2 text-green-500"></i> User Statistics
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-bookmark text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo $userModel->getUserStats($editUser['id'])['bookmark_count']; ?></h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Bookmarks</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-folder text-green-600 dark:text-green-400 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo $userModel->getUserStats($editUser['id'])['category_count']; ?></h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Categories</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-calendar text-purple-600 dark:text-purple-400 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo date('M j, Y', strtotime($editUser['created_at'])); ?></h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Member Since</p>
            </div>
        </div>
    </div>
</div>
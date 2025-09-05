<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Profile Settings</h1>
            <p class="modern-subtitle">Update your account information</p>
        </div>
        <a href="/settings" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Settings
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="modern-card">
            <form method="POST" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Username <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="username" name="username" required
                               value="<?php echo htmlspecialchars($user['username']); ?>"
                               class="modern-input"
                               placeholder="Enter username">
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" required
                               value="<?php echo htmlspecialchars($user['email']); ?>"
                               class="modern-input"
                               placeholder="Enter email">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Account Information
                    </label>
                    <div class="modern-card p-4 bg-gray-50 dark:bg-gray-800">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Member Since:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white">
                                    <?php echo date('F j, Y', strtotime($user['created_at'])); ?>
                                </span>
                            </div>
                            <div>
                                <span class="text-gray-600 dark:text-gray-400">Last Login:</span>
                                <span class="ml-2 font-medium text-gray-900 dark:text-white">
                                    <?php echo $user['last_login'] ? date('F j, Y g:i A', strtotime($user['last_login'])) : 'Never'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="/settings" class="modern-btn modern-btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="modern-btn modern-btn-primary">
                        <i class="fas fa-save mr-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
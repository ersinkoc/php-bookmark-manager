<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Change Password</h1>
            <p class="modern-subtitle">Update your account password</p>
        </div>
        <a href="/settings" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Settings
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="modern-card">
            <form method="POST" class="space-y-6">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Current Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required
                               class="modern-input pl-12"
                               placeholder="Enter current password">
                        <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            New Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="new_password" name="new_password" required
                                   class="modern-input pl-12"
                                   placeholder="Enter new password">
                            <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Must be at least 6 characters</p>
                    </div>
                    
                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Confirm New Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                   class="modern-input pl-12"
                                   placeholder="Confirm new password">
                            <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>
                </div>
                
                <div class="modern-card p-4 bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-shield-alt text-blue-600 dark:text-blue-400 mt-1"></i>
                        <div>
                            <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Security Tips</h4>
                            <ul class="mt-1 text-sm text-blue-700 dark:text-blue-300 space-y-1">
                                <li>• Use a strong, unique password</li>
                                <li>• Don't reuse passwords from other sites</li>
                                <li>• Consider using a password manager</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="/settings" class="modern-btn modern-btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="modern-btn modern-btn-primary">
                        <i class="fas fa-save mr-2"></i> Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="max-w-2xl mx-auto">
    <div class="modern-card">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-slash text-red-600 dark:text-red-400 text-3xl"></i>
            </div>
            <h1 class="modern-title text-red-600 dark:text-red-400">Delete Account</h1>
            <p class="modern-subtitle">This action cannot be undone</p>
        </div>
        
        <div class="modern-card p-6 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 mb-6">
            <h3 class="text-lg font-semibold text-red-800 dark:text-red-200 mb-2">⚠️ Permanent Account Deletion</h3>
            <p class="text-red-700 dark:text-red-300">
                You are about to permanently delete your account and all associated data. This action will:
            </p>
            <ul class="mt-3 space-y-1 text-red-600 dark:text-red-400">
                <li>• Delete your user account permanently</li>
                <li>• Remove all your bookmarks and tags</li>
                <li>• Delete all your categories and preferences</li>
                <li>• You will need to create a new account to use this service again</li>
                <li>• This action cannot be undone</li>
            </ul>
        </div>
        
        <form method="POST" action="/settings/delete-account" class="space-y-6">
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
                    This is required to prevent accidental account deletion
                </p>
            </div>
            
            <div class="modern-card p-4 bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800">
                <div class="flex items-start space-x-3">
                    <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 mt-1"></i>
                    <div>
                        <h4 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Final Warning</h4>
                        <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                            Account deletion is permanent. Make sure you have exported any important data before proceeding.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="/settings/data" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-danger"
                        onclick="return confirm('Are you absolutely sure you want to delete your account? This will permanently delete ALL your data and cannot be undone.')">
                    <i class="fas fa-user-slash mr-2"></i> Delete Account
                </button>
            </div>
        </form>
    </div>
</div>
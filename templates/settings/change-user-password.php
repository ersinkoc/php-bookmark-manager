<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Change User Password</h1>
            <p class="modern-subtitle">Update password for <?php echo htmlspecialchars($user['username']); ?></p>
        </div>
        <a href="/settings/users" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <!-- Change Password Form -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-key mr-2 text-yellow-500"></i> Password Update
        </h2>
        
        <?php if (isset($error)): ?>
            <div class="modern-alert modern-alert-danger mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="modern-alert modern-alert-success mb-6">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="space-y-6">
            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        New Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="new_password" name="new_password" required
                           class="modern-input"
                           placeholder="New password">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">At least 6 characters</p>
                </div>
                
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                           class="modern-input"
                           placeholder="Confirm new password">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="/settings/users" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-key mr-2"></i> Update Password
                </button>
            </div>
        </form>
    </div>
</div>
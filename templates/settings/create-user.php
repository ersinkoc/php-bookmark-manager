<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Create User</h1>
            <p class="modern-subtitle">Add a new user to the system</p>
        </div>
        <a href="/settings/users" class="modern-btn modern-btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
    </div>

    <!-- Create User Form -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-user-plus mr-2 text-green-500"></i> New User Information
        </h2>
        
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="username" name="username" required
                           class="modern-input"
                           placeholder="Username">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">3-20 characters, letters, numbers, and underscores only</p>
                </div>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input type="email" id="email" name="email"
                           class="modern-input"
                           placeholder="Email address">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                           class="modern-input"
                           placeholder="Password">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">At least 6 characters</p>
                </div>
                
                <div>
                    <label for="confirm_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                           class="modern-input"
                           placeholder="Confirm password">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3">
                <a href="/settings/users" class="modern-btn modern-btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-user-plus mr-2"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>
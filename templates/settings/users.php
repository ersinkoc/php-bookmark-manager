<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">User Management</h1>
            <p class="modern-subtitle">Manage all users in the system</p>
        </div>
        <div class="flex space-x-3">
            <a href="/settings/create-user" class="modern-btn modern-btn-primary">
                <i class="fas fa-user-plus mr-2"></i> Create User
            </a>
            <a href="/settings" class="modern-btn modern-btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back to Settings
            </a>
        </div>
    </div>

    <!-- Users Table -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">
            <i class="fas fa-users mr-2 text-blue-500"></i> All Users
        </h2>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Username</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Email</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Bookmarks</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Categories</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Created</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-900 dark:text-white">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php 
                        $stats = $userModel->getUserStats($user['id']);
                        $isAdmin = $user['username'] === 'admin';
                        ?>
                        <tr class="border-b border-gray-100 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-2">
                                    <span class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['username']); ?></span>
                                    <?php if ($isAdmin): ?>
                                        <span class="px-2 py-1 text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded-full">Admin</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($user['email'] ?: 'Not set'); ?></span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full">
                                    <?php echo $stats['bookmark_count']; ?>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-1 text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full">
                                    <?php echo $stats['category_count']; ?>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-sm text-gray-600 dark:text-gray-400"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-2">
                                    <a href="/settings/change-user-password?id=<?php echo $user['id']; ?>" class="modern-btn modern-btn-secondary p-2" title="Change Password">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <?php if (!$isAdmin): ?>
                                        <a href="/settings/edit-user?id=<?php echo $user['id']; ?>" class="modern-btn modern-btn-secondary p-2" title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteModal.show('Delete User', 'Are you sure you want to delete this user? This will also delete all their bookmarks and categories.', '/settings/delete-user', <?php echo $user['id']; ?>, 'User')" class="modern-btn modern-btn-danger p-2" title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">Protected</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if (empty($users)): ?>
            <div class="text-center py-8">
                <i class="fas fa-users text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                <p class="text-gray-500 dark:text-gray-400">No users found</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<div class="space-y-8">
    <!-- Modern Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="modern-title">Categories</h1>
            <p class="modern-subtitle">Organize your bookmarks</p>
        </div>
        <button onclick="window.location.href='/categories/create'" class="modern-btn modern-btn-primary p-2" title="Add Category">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Create Category Form -->
    <div class="modern-card">
        <h2 class="modern-section-title mb-6">Create New Category</h2>
        
        <form method="POST" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" required
                           class="modern-input"
                           placeholder="Category name">
                </div>
                
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Color
                    </label>
                    <input type="color" id="color" name="color" value="#6366f1"
                           class="w-full h-12 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
                
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Icon (optional)
                    </label>
                    <select id="icon" name="icon" class="modern-select">
                        <option value="">Select icon</option>
                        <option value="folder">Folder</option>
                        <option value="briefcase">Briefcase</option>
                        <option value="home">Home</option>
                        <option value="heart">Heart</option>
                        <option value="star">Star</option>
                        <option value="bookmark">Bookmark</option>
                        <option value="tag">Tag</option>
                        <option value="link">Link</option>
                        <option value="globe">Globe</option>
                        <option value="code">Code</option>
                        <option value="book">Book</option>
                        <option value="graduation-cap">Education</option>
                        <option value="music">Music</option>
                        <option value="camera">Camera</option>
                        <option value="gamepad">Games</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button type="submit" class="modern-btn modern-btn-primary p-2" title="Create Category">
                    <i class="fas fa-save"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Categories Grid -->
    <div class="modern-grid">
        <?php foreach ($categories as $category): ?>
            <div class="modern-card hover:shadow-xl transition-all duration-300 group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-6 h-6 rounded-full shadow-sm" style="background-color: <?php echo htmlspecialchars($category['color']); ?>"></div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($category['name']); ?></h3>
                        </div>
                        <?php if ($category['icon']): ?>
                            <i class="fas fa-<?php echo htmlspecialchars($category['icon']); ?> text-gray-500 group-hover:text-indigo-500 transition-colors"></i>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-6">
                        <span class="modern-badge">
                            <i class="fas fa-bookmark mr-1"></i> <?php echo htmlspecialchars($category['bookmark_count'] ?? 0); ?> bookmarks
                        </span>
                        <span class="modern-badge">
                            <i class="fas fa-calendar mr-1"></i> <?php echo date('M j, Y', strtotime($category['created_at'])); ?>
                        </span>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <a href="/bookmarks?category=<?php echo $category['id']; ?>" class="modern-btn modern-btn-secondary p-2" title="View Bookmarks">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="/categories/edit?id=<?php echo $category['id']; ?>" class="modern-btn modern-btn-secondary p-2" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" onclick="deleteModal.show('Delete Category', 'Are you sure you want to delete this category? Bookmarks will be uncategorized.', '/categories/delete', <?php echo $category['id']; ?>, 'Category')" class="modern-btn modern-btn-danger p-2" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($categories)): ?>
        <div class="modern-card text-center py-12">
            <i class="fas fa-folder-open text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No categories yet</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Create your first category to organize your bookmarks!</p>
            <button onclick="window.location.href='/categories/create'" class="modern-btn modern-btn-primary p-2" title="Create Category">
                <i class="fas fa-plus"></i>
            </button>
        </div>
    <?php endif; ?>
</div>
<div class="max-w-2xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Bookmark</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Update your bookmark details</p>
        </div>
        
        <form method="POST" action="/bookmarks/update" class="p-6 space-y-6">
            <input type="hidden" name="id" value="<?php echo $bookmark['id']; ?>">
            
            <!-- URL -->
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    URL <span class="text-red-500">*</span>
                </label>
                <input type="url" id="url" name="url" required
                       value="<?php echo htmlspecialchars($bookmark['url']); ?>"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" required
                       value="<?php echo htmlspecialchars($bookmark['title']); ?>"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Description
                </label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"><?php echo htmlspecialchars($bookmark['description'] ?? ''); ?></textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Category
                </label>
                <select id="category_id" name="category_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo ($bookmark['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tags -->
            <div>
                <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tags
                </label>
                <input type="text" id="tags" name="tags"
                       value="<?php echo htmlspecialchars(!empty($bookmark['tags']) ? implode(', ', $bookmark['tags']) : ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                       placeholder="Enter tags separated by commas">
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Example: web development, tutorial, resources</p>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Private Notes
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"><?php echo htmlspecialchars($bookmark['notes'] ?? ''); ?></textarea>
            </div>

            <!-- Options -->
            <div class="flex items-center space-x-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_favorite" value="1" <?php echo $bookmark['is_favorite'] ? 'checked' : ''; ?> class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Mark as favorite</span>
                </label>
            </div>

            <!-- Stats -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bookmark Statistics</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Created:</span>
                        <span class="text-gray-900 dark:text-white ml-2"><?php echo date('M j, Y', strtotime($bookmark['created_at'])); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Visits:</span>
                        <span class="text-gray-900 dark:text-white ml-2"><?php echo $bookmark['visit_count']; ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Last Updated:</span>
                        <span class="text-gray-900 dark:text-white ml-2"><?php echo date('M j, Y', strtotime($bookmark['updated_at'])); ?></span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Tags:</span>
                        <span class="text-gray-900 dark:text-white ml-2"><?php echo count($bookmark['tags']); ?></span>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="/bookmarks" class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <i class="fas fa-save mr-2"></i> Update Bookmark
                </button>
            </div>
        </form>
    </div>
</div>
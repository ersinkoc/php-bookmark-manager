<div class="max-w-2xl mx-auto">
    <div class="modern-card">
        <div class="mb-6">
            <h1 class="modern-title">Add New Bookmark</h1>
            <p class="modern-subtitle">Save a new link to your collection</p>
        </div>
        
        <form method="POST" class="space-y-6">
            <!-- URL -->
            <div>
                <label for="url" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    URL <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="url" id="url" name="url" required
                           value="<?php echo htmlspecialchars($_GET['url'] ?? ''); ?>"
                           class="modern-input pl-12"
                           placeholder="https://example.com">
                    <i class="fas fa-link absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Title <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" id="title" name="title" required
                           value="<?php echo htmlspecialchars($_GET['title'] ?? ''); ?>"
                           class="modern-input pr-12"
                           placeholder="Enter title">
                    <button type="button" onclick="fetchTitle()" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-indigo-600 hover:text-indigo-800 p-2 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900 transition-colors">
                        <i class="fas fa-magic"></i>
                    </button>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Description
                </label>
                <div class="relative">
                    <textarea id="description" name="description" rows="3"
                              class="modern-input pr-12 resize-none"
                              placeholder="Enter description (optional)"></textarea>
                    <button type="button" onclick="fetchDescription()" class="absolute right-2 top-2 text-indigo-600 hover:text-indigo-800 p-2 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900 transition-colors">
                        <i class="fas fa-magic"></i>
                    </button>
                </div>
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Category
                </label>
                <select id="category_id" name="category_id" class="modern-select">
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>">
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
                       class="modern-input"
                       placeholder="Enter tags separated by commas">
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Example: web development, tutorial, resources</p>
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Private Notes
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="modern-input resize-none"
                          placeholder="Add private notes (optional)"></textarea>
            </div>

            <!-- Options -->
            <div class="modern-card p-4 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900 dark:to-purple-900">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_favorite" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Mark as favorite</span>
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="/bookmarks" class="modern-btn modern-btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-save mr-2"></i> Save Bookmark
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function fetchTitle() {
    const url = document.getElementById('url').value;
    if (!url) {
        return;
    }
    
    // Check if called from button click or automatic
    const button = event && event.target ? event.target.closest('button') : null;
    
    if (button) {
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch(`/index.php/api/fetch-title?url=${encodeURIComponent(url)}`)
            .then(response => response.json())
            .then(data => {
                const title = data.title || '';
                if (title) {
                    document.getElementById('title').value = title;
                }
            })
            .catch(error => {
                console.error('Error fetching title:', error);
            })
            .finally(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
            });
    } else {
        // Called automatically, no button to update
        fetch(`/index.php/api/fetch-title?url=${encodeURIComponent(url)}`)
            .then(response => response.json())
            .then(data => {
                const title = data.title || '';
                if (title) {
                    document.getElementById('title').value = title;
                }
            })
            .catch(error => {
                console.error('Error fetching title:', error);
            });
    }
}

function fetchDescription() {
    const url = document.getElementById('url').value;
    if (!url) {
        return;
    }
    
    // Check if called from button click or automatic
    const button = event && event.target ? event.target.closest('button') : null;
    
    if (button) {
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;
        
        fetch(`/index.php/api/fetch-description?url=${encodeURIComponent(url)}`)
            .then(response => response.json())
            .then(data => {
                const description = data.description || '';
                document.getElementById('description').value = description;
            })
            .catch(error => {
                console.error('Error fetching description:', error);
            })
            .finally(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
            });
    } else {
        // Called automatically, no button to update
        fetch(`/index.php/api/fetch-description?url=${encodeURIComponent(url)}`)
            .then(response => response.json())
            .then(data => {
                const description = data.description || '';
                document.getElementById('description').value = description;
            })
            .catch(error => {
                console.error('Error fetching description:', error);
            });
    }
}

// Auto-fetch title and description when URL changes
document.getElementById('url').addEventListener('blur', function() {
    const url = this.value;
    if (url && !document.getElementById('title').value) {
        fetchTitle();
    }
});
</script>
<div class="max-w-2xl mx-auto">
    <div class="modern-card">
        <div class="mb-6">
            <h1 class="modern-title">Import Bookmarks</h1>
            <p class="modern-subtitle">Import bookmarks from HTML or JSON files</p>
        </div>
        
        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <!-- Modern File Upload -->
            <div>
                <label for="import_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Select File <span class="text-red-500">*</span>
                </label>
                <div class="modern-card border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-indigo-500 dark:hover:border-indigo-400 transition-colors p-8 text-center">
                    <div class="space-y-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mx-auto">
                            <i class="fas fa-cloud-upload-alt text-white text-2xl"></i>
                        </div>
                        <div>
                            <label for="import_file" class="modern-btn modern-btn-primary cursor-pointer">
                                <i class="fas fa-upload mr-2"></i> Upload a file
                            </label>
                            <input id="import_file" name="import_file" type="file" class="sr-only" accept=".html,.htm,.json" required>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            HTML, HTML up to 10MB
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modern Import Options -->
            <div class="modern-card p-6 bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900 dark:to-purple-900">
                <h3 class="modern-section-title mb-4">Import Options</h3>
                <div class="space-y-3">
                    <label class="flex items-center p-3 rounded-lg hover:bg-white dark:hover:bg-gray-800 transition-colors cursor-pointer">
                        <input type="checkbox" name="skip_duplicates" checked class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">Skip duplicate URLs</span>
                    </label>
                    <label class="flex items-center p-3 rounded-lg hover:bg-white dark:hover:bg-gray-800 transition-colors cursor-pointer">
                        <input type="checkbox" name="auto_fetch" checked class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <span class="ml-3 text-sm font-medium text-gray-700 dark:text-gray-300">Auto-fetch missing favicons</span>
                    </label>
                </div>
            </div>

            <!-- Modern Supported Formats -->
            <div class="modern-card p-6 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900 dark:to-cyan-900">
                <h3 class="modern-section-title mb-4">Supported Formats</h3>
                <div class="space-y-3">
                    <div class="flex items-center p-3 rounded-lg bg-white dark:bg-gray-800">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-code text-blue-600 dark:text-blue-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">HTML</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Browser bookmarks export (Netscape format)</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 rounded-lg bg-white dark:bg-gray-800">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-code text-green-600 dark:text-green-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">JSON</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Structured data with full bookmark information</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modern Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="/bookmarks" class="modern-btn modern-btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="modern-btn modern-btn-primary">
                    <i class="fas fa-upload mr-2"></i> Import Bookmarks
                </button>
            </div>
        </form>
    </div>

    <!-- Modern Import Tips -->
    <div class="modern-card mt-6">
        <h3 class="modern-section-title mb-6">Import Tips</h3>
        <div class="space-y-4">
            <div class="modern-card p-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white mb-1">Chrome/Edge</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Use Ctrl+Shift+O → Export bookmarks → Save as HTML file</p>
                    </div>
                </div>
            </div>
            
            <div class="modern-card p-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-info-circle text-orange-600 dark:text-orange-400"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white mb-1">Firefox</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Use Ctrl+Shift+B → Import and Backup → Export Bookmarks to HTML</p>
                    </div>
                </div>
            </div>
            
            <div class="modern-card p-4">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-info-circle text-purple-600 dark:text-purple-400"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white mb-1">Safari</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">File → Export → Bookmarks → Save as HTML file</p>
                    </div>
                </div>
            </div>
            
            <div class="modern-card p-4 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900 dark:to-orange-900">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white mb-1">Note</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Large imports may take some time. Please be patient and don't refresh the page.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
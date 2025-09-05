<!-- Delete Confirmation Modal -->
<div id="deleteModal" style="display: none;" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <!-- Modal Header -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-red-100 dark:bg-red-900">
                    <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-lg"></i>
                </div>
                <div>
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 dark:text-white">Confirm Action</h3>
                    <p id="modalItemType" class="text-sm text-gray-500 dark:text-gray-400"></p>
                </div>
            </div>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <p id="modalMessage" class="text-gray-700 dark:text-gray-300"></p>
            
            <!-- Password field for dangerous actions -->
            <div id="passwordField" style="display: none;" class="mt-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Enter your password to confirm <span class="text-red-500">*</span>
                </label>
                <input type="password" id="modalPassword" 
                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white"
                       placeholder="Enter your password">
            </div>
        </div>

        <!-- Modal Actions -->
        <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200 dark:border-gray-700">
            <button onclick="closeModal()" 
                    class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 rounded-md hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors">
                <i class="fas fa-times mr-2"></i> Cancel
            </button>
            
            <button onclick="submitForm()" 
                    class="px-4 py-2 text-white rounded-md transition-colors bg-red-600 hover:bg-red-700">
                <i class="fas fa-check mr-2"></i>
                <span id="modalButtonText">Delete</span>
            </button>
        </div>
    </div>
</div>

<script>
let modalActionUrl = '';
let modalItemId = '';
let modalIsDangerous = false;

function showModal(title, message, actionUrl, itemId, itemType, isDangerous = false) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalItemType').textContent = itemType;
    document.getElementById('modalMessage').textContent = message;
    modalActionUrl = actionUrl;
    modalItemId = itemId;
    modalIsDangerous = isDangerous;
    
    if (isDangerous) {
        document.getElementById('passwordField').style.display = 'block';
    } else {
        document.getElementById('passwordField').style.display = 'none';
    }
    
    document.getElementById('modalPassword').value = '';
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function submitForm() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = modalActionUrl;
    
    const idInput = document.createElement('input');
    idInput.name = 'id';
    idInput.value = modalItemId;
    form.appendChild(idInput);
    
    if (modalIsDangerous) {
        const password = document.getElementById('modalPassword').value;
        if (!password) {
            alert('Password is required');
            return;
        }
        const passwordInput = document.createElement('input');
        passwordInput.name = 'password';
        passwordInput.value = password;
        form.appendChild(passwordInput);
    }
    
    document.body.appendChild(form);
    form.submit();
}

// Global modal controller
window.deleteModal = {
    show: function(title, message, actionUrl, itemId, itemType, isDangerous = false) {
        showModal(title, message, actionUrl, itemId, itemType, isDangerous);
    }
};

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
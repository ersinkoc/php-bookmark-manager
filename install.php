<?php

require_once __DIR__ . '/src/Installer.php';

$installer = new Installer();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'install':
            // Install database
            if ($installer->installDatabase()) {
                // Admin user is fixed as "admin" for security
                $username = 'admin';
                $password = $_POST['admin_password'] ?? '';
                $email = $_POST['admin_email'] ?? null;
                
                // Validate password
                if (empty($password)) {
                    $installer->addError('Admin password is required');
                } elseif (strlen($password) < 8) {
                    $installer->addError('Admin password must be at least 8 characters long');
                } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
                    $installer->addError('Admin password must contain both letters and numbers');
                } else {
                    if ($installer->createAdminUser($username, $password, $email)) {
                        $installer->runMigration();
                        $installer->cleanup();
                        $installer->createInstallLock();
                        
                        // Redirect to login
                        header('Location: /login');
                        exit;
                    }
                }
            }
            break;
            
        case 'requirements':
            // Just check requirements
            break;
            
        case 'reset':
            // Reset installation
            $installer->removeInstallLock();
            if (file_exists(__DIR__ . '/database/bookmarks.db')) {
                unlink(__DIR__ . '/database/bookmarks.db');
            }
            header('Location: /install.php');
            exit;
    }
}

// Check if already installed
if ($installer->isInstalled()) {
    $alreadyInstalled = true;
} else {
    $alreadyInstalled = false;
}

$requirements = $installer->checkRequirements();
$errors = $installer->getErrors();
$success = $installer->getSuccess();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Bookmark Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <i class="fas fa-bookmark text-6xl text-blue-600 mb-4"></i>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Bookmark Manager</h1>
            <p class="text-gray-600">Installation Wizard</p>
        </div>

        <?php if ($alreadyInstalled): ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span><strong>Already Installed:</strong> The system appears to be already set up.</span>
                </div>
                <div class="mt-2">
                    <a href="/login" class="text-yellow-700 underline">Go to Login</a>
                    or 
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="reset">
                        <button type="submit" class="text-yellow-700 underline">Reset Installation</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Messages -->
        <?php if (!empty($errors)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <h3 class="font-bold mb-2"><i class="fas fa-exclamation-circle mr-2"></i>Errors:</h3>
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <h3 class="font-bold mb-2"><i class="fas fa-check-circle mr-2"></i>Success:</h3>
                <ul class="list-disc list-inside">
                    <?php foreach ($success as $message): ?>
                        <li><?php echo htmlspecialchars($message); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Requirements Check -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                <i class="fas fa-check-circle mr-2 text-green-600"></i>System Requirements
            </h2>
            <div class="space-y-2">
                <?php foreach ($requirements as $requirement => $status): ?>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="font-medium"><?php echo $requirement; ?></span>
                        <span class="<?php echo strpos($status, '✓') !== false ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo $status; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Installation Form -->
        <?php if (!$alreadyInstalled): ?>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-cog mr-2 text-blue-600"></i>Installation
                </h2>
                
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="action" value="install">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="admin_username" class="block text-sm font-medium text-gray-700 mb-2">
                                Admin Username <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="admin_username" name="admin_username" 
                                   value="admin" required readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-100 cursor-not-allowed">
                            <p class="text-xs text-gray-500 mt-1">Username is fixed as "admin" for security</p>
                        </div>
                        
                        <div>
                            <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Admin Password <span class="text-red-500">*</span>
                            </label>
                            <input type="password" id="admin_password" name="admin_password" 
                                   value="admin123" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Minimum 8 characters, must include numbers and letters</p>
                        </div>
                    </div>
                    
                    <div>
                        <label for="admin_email" class="block text-sm font-medium text-gray-700 mb-2">
                            Admin Email (optional)
                        </label>
                        <input type="email" id="admin_email" name="admin_email" 
                               placeholder="admin@example.com"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Used for account recovery (optional)</p>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                        <h4 class="font-medium text-blue-900 mb-2">
                            <i class="fas fa-info-circle mr-2"></i>What will be installed:
                        </h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Database schema with proper relationships</li>
                            <li>• Admin user account with your specified credentials</li>
                            <li>• Default bookmark categories</li>
                            <li>• Database indexes for optimal performance</li>
                            <li>• Security configurations</li>
                        </ul>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                            <i class="fas fa-rocket mr-2"></i>Install Bookmark Manager
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-500 text-sm">
            <p>Bookmark Manager - Installation Wizard</p>
            <p class="mt-1">Need help? Check the documentation or report issues on GitHub.</p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8 p-8">
        <div class="text-center">
            <i class="fas fa-cog text-4xl text-blue-600 mb-4"></i>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Setup <?php echo SITE_NAME; ?></h1>
            <p class="text-gray-600">Create your admin account</p>
        </div>

        <?php if ($flash = $session->getFlash()): ?>
            <div class="bg-<?php echo $flash['type'] === 'error' ? 'red' : 'green'; ?>-100 border border-<?php echo $flash['type'] === 'error' ? 'red' : 'green'; ?>-400 text-<?php echo $flash['type'] === 'error' ? 'red' : 'green'; ?>-700 px-4 py-3 rounded">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?php echo $session->generateCsrfToken(); ?>">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    Admin Username
                </label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    value="admin"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter admin username"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Admin Password
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    value="<?php echo DEFAULT_PASSWORD; ?>"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Enter admin password"
                >
                <p class="text-xs text-gray-500 mt-1">Default password: <?php echo DEFAULT_PASSWORD; ?></p>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email (optional)
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="admin@example.com"
                >
            </div>

            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200"
            >
                Create Admin Account
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="/login" class="text-blue-600 hover:text-blue-800 text-sm">
                <i class="fas fa-arrow-left mr-1"></i> Back to login
            </a>
        </div>
    </div>
</body>
</html>
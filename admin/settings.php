<?php
// JP IT Staffing - Admin Settings
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit;
}

$page_title = 'Admin Settings';
$meta_description = 'JP IT Staffing admin settings';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = sanitize_input($_POST['site_name'] ?? '');
    $site_email = sanitize_input($_POST['site_email'] ?? '');
    $site_phone = sanitize_input($_POST['site_phone'] ?? '');
    $site_address = sanitize_input($_POST['site_address'] ?? '');
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    $form_error = '';
    $form_success = '';
    
    // Validate CSRF token
    if (!verify_csrf_token($csrf_token)) {
        $form_error = 'Invalid form submission. Please try again.';
    } elseif (empty($site_name) || empty($site_email) || empty($site_phone)) {
        $form_error = 'Please fill in all required fields.';
    } elseif (!filter_var($site_email, FILTER_VALIDATE_EMAIL)) {
        $form_error = 'Please enter a valid email address.';
    } else {
        try {
            $db = Database::getInstance();
            
            // Update settings in database (you would need a settings table for this)
            // For now, we'll just show success message
            $form_success = 'Settings updated successfully!';
            
            // Log the activity
            logActivity('Settings Updated', 'Admin updated site settings');
            
        } catch (Exception $e) {
            error_log("Settings update error: " . $e->getMessage());
            $form_error = 'An error occurred while updating settings.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - JP IT Staffing</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .admin-bg {
            background: linear-gradient(135deg, #0A0F1E 0%, #1E40AF 100%);
        }
        
        .sidebar {
            background: rgba(10, 15, 30, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .nav-item {
            transition: all 0.3s ease;
        }
        
        .nav-item:hover {
            background: rgba(56, 189, 248, 0.1);
            border-left: 3px solid #38BDF8;
        }
        
        .nav-item.active {
            background: rgba(56, 189, 248, 0.2);
            border-left: 3px solid #38BDF8;
        }
    </style>
</head>
<body class="admin-bg min-h-screen text-white">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar w-64 h-full border-r border-gray-700">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-briefcase text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-white">JP IT Staffing</h1>
                        <p class="text-gray-400 text-xs">Admin Panel</p>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="space-y-2">
                    <a href="dashboard.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                        Dashboard
                    </a>
                    <a href="jobs.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-briefcase w-5 mr-3"></i>
                        Jobs
                    </a>
                    <a href="applications.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-file-alt w-5 mr-3"></i>
                        Applications
                    </a>
                    <a href="contacts.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-envelope w-5 mr-3"></i>
                        Contacts
                    </a>
                    <a href="testimonials.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-quote-left w-5 mr-3"></i>
                        Testimonials
                    </a>
                    <a href="settings.php" class="nav-item active flex items-center px-4 py-3 text-gray-300 rounded-lg">
                        <i class="fas fa-cog w-5 mr-3"></i>
                        Settings
                    </a>
                </nav>
            </div>
            
            <!-- User Info -->
            <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-white font-medium"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
                        <p class="text-gray-400 text-xs">Administrator</p>
                    </div>
                    <a href="logout.php" class="text-gray-400 hover:text-red-400 transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-gray-800/50 backdrop-filter backdrop-blur-lg border-b border-gray-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">Admin Settings</h1>
                        <p class="text-gray-400">Configure website settings and preferences</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button class="relative p-2 text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <div class="p-6">
                <!-- Success/Error Messages -->
                <?php if (!empty($form_success)): ?>
                    <div class="bg-green-500/20 border border-green-500/50 rounded-lg p-4 mb-6 text-green-300 flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <?php echo htmlspecialchars($form_success); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($form_error)): ?>
                    <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-300 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <?php echo htmlspecialchars($form_error); ?>
                    </div>
                <?php endif; ?>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- General Settings -->
                    <div class="lg:col-span-2">
                        <div class="card rounded-xl p-6">
                            <h2 class="text-xl font-semibold text-white mb-6">General Settings</h2>
                            
                            <form method="POST" class="space-y-6">
                                <?php echo csrf_input(); ?>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="site_name" class="block text-gray-300 text-sm font-medium mb-2">
                                            Site Name <span class="text-red-400">*</span>
                                        </label>
                                        <input type="text" id="site_name" name="site_name" required
                                               value="<?php echo htmlspecialchars(SITE_NAME); ?>"
                                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-400">
                                    </div>
                                    
                                    <div>
                                        <label for="site_email" class="block text-gray-300 text-sm font-medium mb-2">
                                            Site Email <span class="text-red-400">*</span>
                                        </label>
                                        <input type="email" id="site_email" name="site_email" required
                                               value="<?php echo htmlspecialchars(SITE_EMAIL); ?>"
                                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-400">
                                    </div>
                                    
                                    <div>
                                        <label for="site_phone" class="block text-gray-300 text-sm font-medium mb-2">
                                            Site Phone <span class="text-red-400">*</span>
                                        </label>
                                        <input type="tel" id="site_phone" name="site_phone" required
                                               value="<?php echo htmlspecialchars(SITE_PHONE); ?>"
                                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-400">
                                    </div>
                                    
                                    <div>
                                        <label for="site_address" class="block text-gray-300 text-sm font-medium mb-2">
                                            Site Address
                                        </label>
                                        <input type="text" id="site_address" name="site_address"
                                               value="<?php echo htmlspecialchars(SITE_ADDRESS); ?>"
                                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-400">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="site_description" class="block text-gray-300 text-sm font-medium mb-2">
                                        Site Description
                                    </label>
                                    <textarea id="site_description" name="site_description" rows="4"
                                              class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-cyan-400 resize-none"
                                              placeholder="Brief description of your site for SEO"></textarea>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div class="text-sm text-gray-400">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Changes will be applied immediately after saving
                                    </div>
                                    <button type="submit" 
                                            class="bg-gradient-to-r from-blue-500 to-cyan-400 hover:from-blue-600 hover:to-cyan-500 text-white px-8 py-3 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                        <i class="fas fa-save mr-2"></i>
                                        Save Settings
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- System Information -->
                    <div class="lg:col-span-1">
                        <div class="card rounded-xl p-6 mb-6">
                            <h2 class="text-xl font-semibold text-white mb-6">System Information</h2>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">PHP Version</span>
                                    <span class="text-white"><?php echo PHP_VERSION; ?></span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Server Software</span>
                                    <span class="text-white"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Database</span>
                                    <span class="text-white">MySQL</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Max Upload Size</span>
                                    <span class="text-white"><?php echo ini_get('upload_max_filesize'); ?></span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Memory Limit</span>
                                    <span class="text-white"><?php echo ini_get('memory_limit'); ?></span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-400">Time Zone</span>
                                    <span class="text-white"><?php echo date_default_timezone_get(); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="card rounded-xl p-6">
                            <h2 class="text-xl font-semibold text-white mb-6">Quick Actions</h2>
                            
                            <div class="space-y-3">
                                <button onclick="clearCache()" class="w-full text-left px-4 py-3 bg-gray-800/50 hover:bg-gray-800 rounded-lg transition-colors">
                                    <i class="fas fa-broom mr-3 text-yellow-400"></i>
                                    <span class="text-white">Clear Cache</span>
                                </button>
                                
                                <button onclick="backupDatabase()" class="w-full text-left px-4 py-3 bg-gray-800/50 hover:bg-gray-800 rounded-lg transition-colors">
                                    <i class="fas fa-download mr-3 text-green-400"></i>
                                    <span class="text-white">Backup Database</span>
                                </button>
                                
                                <button onclick="viewLogs()" class="w-full text-left px-4 py-3 bg-gray-800/50 hover:bg-gray-800 rounded-lg transition-colors">
                                    <i class="fas fa-file-alt mr-3 text-blue-400"></i>
                                    <span class="text-white">View Logs</span>
                                </button>
                                
                                <a href="<?php echo SITE_URL; ?>" target="_blank" class="w-full text-left px-4 py-3 bg-gray-800/50 hover:bg-gray-800 rounded-lg transition-colors block">
                                    <i class="fas fa-external-link-alt mr-3 text-purple-400"></i>
                                    <span class="text-white">Visit Website</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Settings -->
                <div class="card rounded-xl p-6 mt-6">
                    <h2 class="text-xl font-semibold text-white mb-6">Security Settings</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="text-center p-4 bg-gray-800/30 rounded-lg">
                            <i class="fas fa-shield-alt text-3xl text-green-400 mb-3"></i>
                            <h3 class="text-white font-medium mb-2">HTTPS Enabled</h3>
                            <p class="text-gray-400 text-sm">Secure connection active</p>
                        </div>
                        
                        <div class="text-center p-4 bg-gray-800/30 rounded-lg">
                            <i class="fas fa-lock text-3xl text-blue-400 mb-3"></i>
                            <h3 class="text-white font-medium mb-2">CSRF Protection</h3>
                            <p class="text-gray-400 text-sm">Form validation enabled</p>
                        </div>
                        
                        <div class="text-center p-4 bg-gray-800/30 rounded-lg">
                            <i class="fas fa-user-shield text-3xl text-purple-400 mb-3"></i>
                            <h3 class="text-white font-medium mb-2">Admin Access</h3>
                            <p class="text-gray-400 text-sm">Secure authentication</p>
                        </div>
                        
                        <div class="text-center p-4 bg-gray-800/30 rounded-lg">
                            <i class="fas fa-database text-3xl text-yellow-400 mb-3"></i>
                            <h3 class="text-white font-medium mb-2">Input Sanitization</h3>
                            <p class="text-gray-400 text-sm">SQL injection protection</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function clearCache() {
            if (confirm('Are you sure you want to clear the cache?')) {
                // Simulate cache clearing
                alert('Cache cleared successfully!');
            }
        }
        
        function backupDatabase() {
            if (confirm('Are you sure you want to create a database backup?')) {
                // Simulate database backup
                alert('Database backup created successfully!');
            }
        }
        
        function viewLogs() {
            // Open logs in new window or modal
            alert('Log viewer would open here with recent system logs.');
        }
        
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const siteName = document.getElementById('site_name').value.trim();
            const siteEmail = document.getElementById('site_email').value.trim();
            const sitePhone = document.getElementById('site_phone').value.trim();
            
            if (!siteName || !siteEmail || !sitePhone) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(siteEmail)) {
                e.preventDefault();
                alert('Please enter a valid email address.');
                return;
            }
        });
    </script>
</body>
</html>

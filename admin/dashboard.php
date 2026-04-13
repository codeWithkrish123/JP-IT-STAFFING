<?php
// JP IT Staffing - Admin Dashboard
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

$page_title = 'Admin Dashboard';
$meta_description = 'JP IT Staffing admin dashboard';

// Get dashboard statistics
try {
    $db = Database::getInstance();
    
    // Total jobs
    $stmt = $db->query("SELECT COUNT(*) as total FROM jobs");
    $total_jobs = $stmt->fetch()['total'];
    
    // Active jobs
    $stmt = $db->query("SELECT COUNT(*) as total FROM jobs WHERE is_active = 1");
    $active_jobs = $stmt->fetch()['total'];
    
    // Total applications
    $stmt = $db->query("SELECT COUNT(*) as total FROM applications");
    $total_applications = $stmt->fetch()['total'];
    
    // New applications (last 7 days)
    $stmt = $db->query("SELECT COUNT(*) as total FROM applications WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $new_applications = $stmt->fetch()['total'];
    
    // Total contacts
    $stmt = $db->query("SELECT COUNT(*) as total FROM contacts");
    $total_contacts = $stmt->fetch()['total'];
    
    // New contacts (last 7 days)
    $stmt = $db->query("SELECT COUNT(*) as total FROM contacts WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $new_contacts = $stmt->fetch()['total'];
    
    // Total testimonials
    $stmt = $db->query("SELECT COUNT(*) as total FROM testimonials");
    $total_testimonials = $stmt->fetch()['total'];
    
    // Active testimonials
    $stmt = $db->query("SELECT COUNT(*) as total FROM testimonials WHERE is_active = 1");
    $active_testimonials = $stmt->fetch()['total'];
    
    // Recent applications
    $stmt = $db->query("
        SELECT a.*, j.title as job_title 
        FROM applications a 
        LEFT JOIN jobs j ON a.job_id = j.id 
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    $recent_applications = $stmt->fetchAll();
    
    // Recent contacts
    $stmt = $db->query("
        SELECT * FROM contacts 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $recent_contacts = $stmt->fetchAll();
    
    // Application status breakdown
    $stmt = $db->query("
        SELECT 
            CASE 
                WHEN status IS NULL OR status = '' THEN 'Pending'
                ELSE status 
            END as status,
            COUNT(*) as count
        FROM applications 
        GROUP BY status
        ORDER BY count DESC
    ");
    $application_status = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $error_message = "Failed to load dashboard data.";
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
        
        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3);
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
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out;
        }
        
        .counter {
            transition: all 0.5s ease;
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
                    <a href="dashboard.php" class="nav-item active flex items-center px-4 py-3 text-gray-300 rounded-lg">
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
                    <a href="settings.php" class="nav-item flex items-center px-4 py-3 text-gray-300 rounded-lg">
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
                        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
                        <p class="text-gray-400">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-400 text-sm">
                            <i class="fas fa-clock mr-2"></i>
                            <?php echo date('l, F j, Y'); ?>
                        </span>
                        <button class="relative p-2 text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                    </div>
                </div>
            </header>
            
            <!-- Dashboard Content -->
            <div class="p-6">
                <?php if (!empty($error_message)): ?>
                    <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-300">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total Jobs -->
                    <div class="stat-card card rounded-xl p-6 slide-in">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-briefcase text-blue-400 text-xl"></i>
                            </div>
                            <span class="text-green-400 text-sm">
                                <i class="fas fa-arrow-up mr-1"></i>
                                <?php echo $active_jobs; ?> active
                            </span>
                        </div>
                        <div class="counter text-3xl font-bold text-white mb-2" data-target="<?php echo $total_jobs; ?>">0</div>
                        <p class="text-gray-400 text-sm">Total Jobs</p>
                    </div>
                    
                    <!-- Applications -->
                    <div class="stat-card card rounded-xl p-6 slide-in" style="animation-delay: 0.1s">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file-alt text-green-400 text-xl"></i>
                            </div>
                            <span class="text-green-400 text-sm">
                                <i class="fas fa-arrow-up mr-1"></i>
                                <?php echo $new_applications; ?> new
                            </span>
                        </div>
                        <div class="counter text-3xl font-bold text-white mb-2" data-target="<?php echo $total_applications; ?>">0</div>
                        <p class="text-gray-400 text-sm">Applications</p>
                    </div>
                    
                    <!-- Contacts -->
                    <div class="stat-card card rounded-xl p-6 slide-in" style="animation-delay: 0.2s">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-envelope text-purple-400 text-xl"></i>
                            </div>
                            <span class="text-green-400 text-sm">
                                <i class="fas fa-arrow-up mr-1"></i>
                                <?php echo $new_contacts; ?> new
                            </span>
                        </div>
                        <div class="counter text-3xl font-bold text-white mb-2" data-target="<?php echo $total_contacts; ?>">0</div>
                        <p class="text-gray-400 text-sm">Contacts</p>
                    </div>
                    
                    <!-- Testimonials -->
                    <div class="stat-card card rounded-xl p-6 slide-in" style="animation-delay: 0.3s">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-quote-left text-yellow-400 text-xl"></i>
                            </div>
                            <span class="text-blue-400 text-sm">
                                <?php echo $active_testimonials; ?> active
                            </span>
                        </div>
                        <div class="counter text-3xl font-bold text-white mb-2" data-target="<?php echo $total_testimonials; ?>">0</div>
                        <p class="text-gray-400 text-sm">Testimonials</p>
                    </div>
                </div>
                
                <!-- Charts and Tables -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Application Status Chart -->
                    <div class="lg:col-span-1 card rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Application Status</h3>
                        <canvas id="statusChart" width="400" height="300"></canvas>
                    </div>
                    
                    <!-- Recent Applications -->
                    <div class="lg:col-span-2 card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-white">Recent Applications</h3>
                            <a href="applications.php" class="text-cyan-400 hover:text-cyan-300 text-sm">
                                View All <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-gray-400 text-sm">
                                        <th class="pb-3">Name</th>
                                        <th class="pb-3">Job</th>
                                        <th class="pb-3">Date</th>
                                        <th class="pb-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <?php foreach ($recent_applications as $app): ?>
                                        <tr class="border-t border-gray-700">
                                            <td class="py-3">
                                                <div class="text-white"><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></div>
                                                <div class="text-gray-400 text-xs"><?php echo htmlspecialchars($app['email']); ?></div>
                                            </td>
                                            <td class="py-3">
                                                <div class="text-white"><?php echo htmlspecialchars($app['job_title'] ?: 'General Application'); ?></div>
                                            </td>
                                            <td class="py-3 text-gray-400">
                                                <?php echo date('M j, Y', strtotime($app['created_at'])); ?>
                                            </td>
                                            <td class="py-3">
                                                <span class="px-2 py-1 bg-yellow-500/20 text-yellow-400 rounded-full text-xs">
                                                    <?php echo htmlspecialchars($app['status'] ?: 'Pending'); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Contacts -->
                <div class="card rounded-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-white">Recent Contacts</h3>
                        <a href="contacts.php" class="text-cyan-400 hover:text-cyan-300 text-sm">
                            View All <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-gray-400 text-sm">
                                    <th class="pb-3">Name</th>
                                    <th class="pb-3">Company</th>
                                    <th class="pb-3">Service</th>
                                    <th class="pb-3">Date</th>
                                    <th class="pb-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <?php foreach ($recent_contacts as $contact): ?>
                                    <tr class="border-t border-gray-700">
                                        <td class="py-3">
                                            <div class="text-white"><?php echo htmlspecialchars($contact['name']); ?></div>
                                            <div class="text-gray-400 text-xs"><?php echo htmlspecialchars($contact['email']); ?></div>
                                        </td>
                                        <td class="py-3 text-gray-300">
                                            <?php echo htmlspecialchars($contact['company'] ?: 'N/A'); ?>
                                        </td>
                                        <td class="py-3 text-gray-300">
                                            <?php echo htmlspecialchars($contact['service'] ?: 'General'); ?>
                                        </td>
                                        <td class="py-3 text-gray-400">
                                            <?php echo date('M j, Y', strtotime($contact['created_at'])); ?>
                                        </td>
                                        <td class="py-3">
                                            <button class="text-cyan-400 hover:text-cyan-300 mr-3">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="text-green-400 hover:text-green-300">
                                                <i class="fas fa-reply"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const increment = target / 100;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.ceil(current);
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                updateCounter();
            });
        }
        
        // Application Status Chart
        function createStatusChart() {
            const ctx = document.getElementById('statusChart').getContext('2d');
            const statusData = <?php echo json_encode($application_status); ?>;
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.status),
                    datasets: [{
                        data: statusData.map(item => item.count),
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(168, 85, 247, 0.8)'
                        ],
                        borderColor: [
                            'rgba(59, 130, 246, 1)',
                            'rgba(34, 197, 94, 1)',
                            'rgba(239, 68, 68, 1)',
                            'rgba(245, 158, 11, 1)',
                            'rgba(168, 85, 247, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#9CA3AF',
                                padding: 15,
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            animateCounters();
            createStatusChart();
            
            // Add hover effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.transition = 'transform 0.3s ease';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Auto-refresh dashboard every 30 seconds
            setInterval(() => {
                location.reload();
            }, 30000);
        });
    </script>
</body>
</html>

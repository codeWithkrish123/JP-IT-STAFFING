<?php
// JP IT Staffing - Admin Applications Management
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

$page_title = 'Applications Management';
$meta_description = 'JP IT Staffing admin applications management';

// Handle CRUD operations
$action = sanitize_input($_GET['action'] ?? '');
$application_id = intval($_GET['id'] ?? 0);

if ($action === 'delete' && $application_id > 0) {
    try {
        $db = Database::getInstance();
        $stmt = $db->prepare("DELETE FROM applications WHERE id = ?");
        $stmt->execute([$application_id]);
        
        $_SESSION['success'] = 'Application deleted successfully.';
        header('Location: applications.php');
        exit;
    } catch (Exception $e) {
        error_log("Delete application error: " . $e->getMessage());
        $_SESSION['error'] = 'Failed to delete application.';
    }
}

if ($action === 'update_status' && $application_id > 0) {
    $status = sanitize_input($_POST['status'] ?? '');
    if (!empty($status)) {
        try {
            $db = Database::getInstance();
            $stmt = $db->prepare("UPDATE applications SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $application_id]);
            
            $_SESSION['success'] = 'Application status updated successfully.';
            header('Location: applications.php');
            exit;
        } catch (Exception $e) {
            error_log("Update application status error: " . $e->getMessage());
            $_SESSION['error'] = 'Failed to update application status.';
        }
    }
}

// Get applications with pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

try {
    $db = Database::getInstance();
    
    // Get total applications count
    $stmt = $db->query("SELECT COUNT(*) as total FROM applications");
    $total_applications = $stmt->fetch()['total'];
    $total_pages = ceil($total_applications / $per_page);
    
    // Get applications with job titles
    $stmt = $db->prepare("
        SELECT a.*, j.title as job_title 
        FROM applications a 
        LEFT JOIN jobs j ON a.job_id = j.id 
        ORDER BY a.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$per_page, $offset]);
    $applications = $stmt->fetchAll();
    
} catch (Exception $e) {
    error_log("Applications list error: " . $e->getMessage());
    $error_message = "Failed to load applications data.";
    $applications = [];
    $total_applications = 0;
    $total_pages = 0;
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
        
        .btn-action {
            transition: all 0.2s ease;
        }
        
        .btn-action:hover {
            transform: scale(1.1);
        }
        
        .status-badge {
            transition: all 0.3s ease;
        }
        
        .table-row {
            transition: background-color 0.2s ease;
        }
        
        .table-row:hover {
            background: rgba(56, 189, 248, 0.05);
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
                    <a href="applications.php" class="nav-item active flex items-center px-4 py-3 text-gray-300 rounded-lg">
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
                        <h1 class="text-2xl font-bold text-white">Applications Management</h1>
                        <p class="text-gray-400">Manage job applications and candidate information</p>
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
                <?php if (!empty($_SESSION['success'])): ?>
                    <div class="bg-green-500/20 border border-green-500/50 rounded-lg p-4 mb-6 text-green-300 flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($_SESSION['error'])): ?>
                    <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-300 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error_message)): ?>
                    <div class="bg-red-500/20 border border-red-500/50 rounded-lg p-4 mb-6 text-red-300">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-file-alt text-blue-400 text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-white mb-2"><?php echo $total_applications; ?></div>
                        <p class="text-gray-400 text-sm">Total Applications</p>
                    </div>
                    
                    <div class="card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-clock text-yellow-400 text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-white mb-2">
                            <?php 
                            $pending_count = 0;
                            foreach ($applications as $app) {
                                if (empty($app['status']) || $app['status'] === 'Pending') $pending_count++;
                            }
                            echo $pending_count;
                            ?>
                        </div>
                        <p class="text-gray-400 text-sm">Pending Review</p>
                    </div>
                    
                    <div class="card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check text-green-400 text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-white mb-2">
                            <?php 
                            $approved_count = 0;
                            foreach ($applications as $app) {
                                if ($app['status'] === 'Approved') $approved_count++;
                            }
                            echo $approved_count;
                            ?>
                        </div>
                        <p class="text-gray-400 text-sm">Approved</p>
                    </div>
                    
                    <div class="card rounded-xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-red-500/20 rounded-lg flex items-center justify-center">
                                <i class="fas fa-times text-red-400 text-xl"></i>
                            </div>
                        </div>
                        <div class="text-3xl font-bold text-white mb-2">
                            <?php 
                            $rejected_count = 0;
                            foreach ($applications as $app) {
                                if ($app['status'] === 'Rejected') $rejected_count++;
                            }
                            echo $rejected_count;
                            ?>
                        </div>
                        <p class="text-gray-400 text-sm">Rejected</p>
                    </div>
                </div>
                
                <!-- Search and Filters -->
                <div class="card rounded-xl p-6 mb-6">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text" id="search-applications" placeholder="Search applications by name, email, or job title..." 
                                   class="w-full px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
                        </div>
                        <select id="filter-status" class="px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-cyan-400">
                            <option value="">All Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Interview">Interview</option>
                            <option value="Offer">Offer</option>
                        </select>
                        <select id="filter-date" class="px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-cyan-400">
                            <option value="">All Dates</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                        </select>
                    </div>
                </div>
                
                <!-- Applications Table -->
                <div class="card rounded-xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-700">
                                    <th class="text-left p-4 text-gray-300 font-medium">
                                        <input type="checkbox" id="select-all" class="rounded border-gray-600 bg-gray-800 text-cyan-400 focus:ring-cyan-500">
                                    </th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Applicant</th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Job</th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Experience</th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Applied</th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Status</th>
                                    <th class="text-left p-4 text-gray-300 font-medium">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($applications)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center p-8 text-gray-400">
                                            <i class="fas fa-file-alt text-4xl mb-4 block opacity-50"></i>
                                            No applications found.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($applications as $application): ?>
                                        <tr class="table-row border-b border-gray-700/50" data-application-id="<?php echo $application['id']; ?>">
                                            <td class="p-4">
                                                <input type="checkbox" class="application-checkbox rounded border-gray-600 bg-gray-800 text-cyan-400 focus:ring-cyan-500" value="<?php echo $application['id']; ?>">
                                            </td>
                                            <td class="p-4">
                                                <div class="flex items-center">
                                                    <div>
                                                        <div class="text-white font-medium"><?php echo htmlspecialchars($application['first_name'] . ' ' . $application['last_name']); ?></div>
                                                        <div class="text-gray-400 text-sm"><?php echo htmlspecialchars($application['email']); ?></div>
                                                        <?php if (!empty($application['phone'])): ?>
                                                            <div class="text-gray-500 text-xs"><?php echo htmlspecialchars($application['phone']); ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-4">
                                                <div>
                                                    <div class="text-white"><?php echo htmlspecialchars($application['job_title'] ?: 'General Application'); ?></div>
                                                    <?php if (!empty($application['company'])): ?>
                                                        <div class="text-gray-400 text-sm"><?php echo htmlspecialchars($application['company']); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="p-4 text-gray-300">
                                                <?php echo htmlspecialchars($application['experience'] ?: 'Not specified'); ?>
                                            </td>
                                            <td class="p-4 text-gray-400 text-sm">
                                                <?php echo date('M j, Y', strtotime($application['created_at'])); ?>
                                            </td>
                                            <td class="p-4">
                                                <select class="status-select px-2 py-1 bg-gray-800 border border-gray-600 rounded text-sm text-white" 
                                                        onchange="updateStatus(<?php echo $application['id']; ?>, this.value)">
                                                    <option value="Pending" <?php echo ($application['status'] ?: 'Pending') === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Approved" <?php echo $application['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                                    <option value="Rejected" <?php echo $application['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                    <option value="Interview" <?php echo $application['status'] === 'Interview' ? 'selected' : ''; ?>>Interview</option>
                                                    <option value="Offer" <?php echo $application['status'] === 'Offer' ? 'selected' : ''; ?>>Offer</option>
                                                </select>
                                            </td>
                                            <td class="p-4">
                                                <div class="flex items-center space-x-2">
                                                    <button onclick="viewApplication(<?php echo $application['id']; ?>)" class="btn-action text-cyan-400 hover:text-cyan-300" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <?php if (!empty($application['resume_path'])): ?>
                                                        <a href="/<?php echo htmlspecialchars($application['resume_path']); ?>" target="_blank" class="btn-action text-green-400 hover:text-green-300" title="Download Resume">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <button onclick="deleteApplication(<?php echo $application['id']; ?>)" class="btn-action text-red-400 hover:text-red-300" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Bulk Actions -->
                    <div class="border-t border-gray-700 p-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <button id="bulk-delete" class="text-red-400 hover:text-red-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                <i class="fas fa-trash mr-2"></i>
                                Delete Selected
                            </button>
                            <button id="bulk-approve" class="text-green-400 hover:text-green-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                <i class="fas fa-check mr-2"></i>
                                Approve Selected
                            </button>
                            <button id="bulk-reject" class="text-red-400 hover:text-red-300 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                <i class="fas fa-times mr-2"></i>
                                Reject Selected
                            </button>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <div class="flex items-center space-x-2">
                                <?php if ($page > 1): ?>
                                    <a href="?page=<?php echo $page - 1; ?>" class="px-3 py-1 bg-gray-800 hover:bg-gray-700 rounded text-gray-300">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <span class="text-gray-400">
                                    Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                                </span>
                                
                                <?php if ($page < $total_pages): ?>
                                    <a href="?page=<?php echo $page + 1; ?>" class="px-3 py-1 bg-gray-800 hover:bg-gray-700 rounded text-gray-300">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Application View Modal -->
    <div id="applicationModal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-gray-900 rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-gray-900 border-b border-gray-700 p-6 flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Application Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="applicationModalContent" class="p-6">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('search-applications').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.table-row');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // Filter functionality
        document.getElementById('filter-status').addEventListener('change', filterApplications);
        document.getElementById('filter-date').addEventListener('change', filterApplications);
        
        function filterApplications() {
            const statusFilter = document.getElementById('filter-status').value;
            const dateFilter = document.getElementById('filter-date').value;
            const rows = document.querySelectorAll('.table-row');
            
            rows.forEach(row => {
                const status = row.querySelector('.status-select').value;
                const dateText = row.cells[4].textContent;
                const date = new Date(dateText);
                let dateMatch = true;
                
                if (dateFilter === 'today') {
                    const today = new Date();
                    dateMatch = date.toDateString() === today.toDateString();
                } else if (dateFilter === 'week') {
                    const weekAgo = new Date();
                    weekAgo.setDate(weekAgo.getDate() - 7);
                    dateMatch = date >= weekAgo;
                } else if (dateFilter === 'month') {
                    const monthAgo = new Date();
                    monthAgo.setMonth(monthAgo.getMonth() - 1);
                    dateMatch = date >= monthAgo;
                }
                
                const statusMatch = !statusFilter || status === statusFilter;
                
                row.style.display = statusMatch && dateMatch ? '' : 'none';
            });
        }
        
        // Select all functionality
        document.getElementById('select-all').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.application-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
        
        // Individual checkbox change
        document.querySelectorAll('.application-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });
        
        function updateBulkActions() {
            const checkedBoxes = document.querySelectorAll('.application-checkbox:checked');
            const bulkButtons = document.querySelectorAll('#bulk-delete, #bulk-approve, #bulk-reject');
            
            bulkButtons.forEach(button => {
                button.disabled = checkedBoxes.length === 0;
            });
        }
        
        // Bulk actions
        document.getElementById('bulk-delete').addEventListener('click', function() {
            const checkedBoxes = document.querySelectorAll('.application-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            
            if (confirm('Are you sure you want to delete ' + ids.length + ' application(s)?')) {
                bulkAction('delete', ids);
            }
        });
        
        document.getElementById('bulk-approve').addEventListener('click', function() {
            const checkedBoxes = document.querySelectorAll('.application-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            bulkAction('approve', ids);
        });
        
        document.getElementById('bulk-reject').addEventListener('click', function() {
            const checkedBoxes = document.querySelectorAll('.application-checkbox:checked');
            const ids = Array.from(checkedBoxes).map(cb => cb.value);
            bulkAction('reject', ids);
        });
        
        function bulkAction(action, ids) {
            const formData = new FormData();
            formData.append('action', 'bulk_' + action);
            formData.append('ids', JSON.stringify(ids));
            
            fetch('applications-bulk.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        // Individual actions
        function updateStatus(id, status) {
            const formData = new FormData();
            formData.append('status', status);
            
            fetch('?action=update_status&id=' + id, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    location.reload();
                } else {
                    alert('Failed to update status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        function deleteApplication(id) {
            if (confirm('Are you sure you want to delete this application? This action cannot be undone.')) {
                window.location.href = '?action=delete&id=' + id;
            }
        }
        
        function viewApplication(id) {
            fetch('application-view.php?id=' + id)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('applicationModalContent').innerHTML = html;
                    document.getElementById('applicationModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load application details.');
                });
        }
        
        function closeModal() {
            document.getElementById('applicationModal').classList.add('hidden');
        }
        
        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
        
        // Close modal on background click
        document.getElementById('applicationModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>

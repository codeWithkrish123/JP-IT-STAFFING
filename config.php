<?php
// JP IT Staffing - Configuration File
// Database Configuration
// For infinityfree, DB_HOST should be from your control panel (e.g., sqlxxx.infinityfree.com)
// If localhost doesn't work, check your infinityfree MySQL panel for the correct hostname
define('DB_HOST', 'sql207.infinityfree.com');
define('DB_NAME', 'jp_it_staffing');
define('DB_USER', 'if0_41645730');
define('DB_PASS', 'UITw2Y1Ix43a0');

// Site Configuration
define('SITE_NAME', 'JP IT Staffing');
define('SITE_URL', 'http://jpitstaffing.infinityfreeapp.com');
define('SITE_EMAIL', 'info@jpitstaffing.com');
define('SITE_PHONE', '+1 (555) 123-4567');
define('SITE_ADDRESS', '123 Tech Boulevard, Silicon Valley, CA 94025');

// Email Configuration (PHPMailer)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'sahkrish1406@gmail.com');
define('SMTP_PASSWORD', 'otve cnni iayf xsrv');
define('SMTP_FROM_EMAIL', 'info@jpitstaffing.com');
define('SMTP_FROM_NAME', 'JP IT Staffing');

// Security Configuration
define('HASH_ALGO', PASSWORD_DEFAULT);
define('SESSION_NAME', 'jp_it_staffing_session');
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Pagination
define('JOBS_PER_PAGE', 10);
define('APPLICATIONS_PER_PAGE', 20);

// Timezone
date_default_timezone_set('America/New_York');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Helper Functions

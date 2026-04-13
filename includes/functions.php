<?php
// JP IT Staffing - Utility Functions

require_once __DIR__ . '/db.php';

// ================= SECURITY FUNCTIONS ================= //

function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_input() {
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

// ================= AUTH FUNCTIONS ================= //

function is_admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: /admin/login.php');
        exit();
    }
}

// ================= DATE FUNCTIONS ================= //

function format_date($date) {
    return $date ? date('M j, Y', strtotime($date)) : '';
}

function format_datetime($date) {
    return $date ? date('M j, Y h:i A', strtotime($date)) : '';
}

// ================= EMAIL FUNCTIONS ================= //

function safeRequireMailer() {
    $path = __DIR__ . '/mailer.php';
    if (!file_exists($path)) {
        error_log("Mailer file missing");
        return false;
    }
    require_once $path;
    return true;
}

function sendContactNotification($name, $email, $phone, $company, $service, $message) {
    if (!safeRequireMailer()) return false;

    $name = sanitize_input($name);
    $email = sanitize_input($email);
    $message = sanitize_input($message);

    $subject = "New Contact - $name";

    $body = "
    <h2>New Contact Form</h2>
    <p><b>Name:</b> $name</p>
    <p><b>Email:</b> $email</p>
    <p><b>Phone:</b> $phone</p>
    <p><b>Company:</b> $company</p>
    <p><b>Service:</b> $service</p>
    <p><b>Message:</b> $message</p>
    ";

    return sendEmail(SITE_EMAIL, $subject, $body);
}

function sendApplicationConfirmation($first_name, $email, $job_title) {
    if (!safeRequireMailer()) return false;

    $first_name = sanitize_input($first_name);

    $subject = "Application Received";

    $body = "
    <h2>Thank You!</h2>
    <p>Dear $first_name,</p>
    <p>Your application for <b>$job_title</b> is received.</p>
    <p>We will contact you soon.</p>
    ";

    return sendEmail($email, $subject, $body);
}

function sendApplicationNotification($application_id, $first_name, $last_name, $email, $job_title, $resume_path) {
    if (!safeRequireMailer()) return false;

    $first_name = sanitize_input($first_name);
    $last_name = sanitize_input($last_name);
    $email = sanitize_input($email);

    $subject = "New Application - $first_name $last_name";

    $body = "
    <h2>New Job Application</h2>
    <p><b>Application ID:</b> #$application_id</p>
    <p><b>Name:</b> $first_name $last_name</p>
    <p><b>Email:</b> $email</p>
    <p><b>Job:</b> $job_title</p>
    <p><b>Resume:</b> $resume_path</p>
    ";

    return sendEmail(SITE_EMAIL, $subject, $body);
}

// Simple sendEmail function (fallback)
function sendEmail($to, $subject, $body) {
    // Simple mail() function as fallback
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    
    return mail($to, $subject, $body, $headers);
}

// ================= VALIDATION ================= //

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function isValidPhone($phone) {
    $phone = preg_replace('/\D/', '', $phone);
    return strlen($phone) >= 10 && strlen($phone) <= 15;
}

// ================= UTILITIES ================= //

function generateSlug($text) {
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
}

function truncateText($text, $length = 100) {
    return strlen($text) <= $length ? $text : substr($text, 0, $length) . '...';
}

function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

// ================= FILE UPLOAD ================= //

function handleFileUpload($file) {
    $allowedExtensions = ['pdf', 'doc', 'docx'];
    $maxSize = 5 * 1024 * 1024;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload failed'];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExtensions)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }

    $filename = uniqid() . '.' . $ext;
    $uploadDir = __DIR__ . '/../uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        return ['success' => true, 'file' => $filename];
    }

    return ['success' => false, 'error' => 'Upload failed'];
}

// ================= API RESPONSE ================= //

function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function successResponse($msg, $data = []) {
    jsonResponse(['success' => true, 'message' => $msg, 'data' => $data]);
}

function errorResponse($msg, $status = 400) {
    jsonResponse(['success' => false, 'message' => $msg], $status);
}

// ================= LOGGING ================= //

function logActivity($action, $details = '') {
    try {
        $db = Database::getInstance();
        $admin_id = $_SESSION['admin_id'] ?? null;

        $stmt = $db->prepare("
            INSERT INTO activity_logs (admin_id, action, details)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$admin_id, $action, $details]);
    } catch (Exception $e) {
        error_log($e->getMessage());
    }
}
?>
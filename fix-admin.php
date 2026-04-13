<?php
// Quick fix for admin login issue
require_once __DIR__ . '/../includes/db.php';

try {
    $db = Database::getInstance();
    
    // Delete existing admin user
    $delete_stmt = $db->prepare("DELETE FROM admin_users WHERE username = 'admin'");
    $delete_stmt->execute();
    
    // Create new admin user with correct password hash
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $insert_stmt = $db->prepare("INSERT INTO admin_users (username, password_hash, email, full_name) VALUES (?, ?, ?)");
    $insert_stmt->execute(['admin', $password_hash, 'admin@jpitstaffing.com', 'System Administrator']);
    
    echo "Admin user reset successfully! You can now login with:<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br><br>";
    echo '<a href="login.php">Go to Login</a>';
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

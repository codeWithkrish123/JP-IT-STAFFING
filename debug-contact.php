<?php
// Debug script for contact page issues
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Contact Page Debug</h1>";

// Test 1: Check if config.php loads
echo "<h2>Test 1: Config.php</h2>";
try {
    require_once __DIR__ . '/config.php';
    echo "<p style='color:green'>✓ Config loaded successfully</p>";
    echo "<p>SITE_URL: " . SITE_URL . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Config failed: " . $e->getMessage() . "</p>";
}

// Test 2: Check if functions.php loads
echo "<h2>Test 2: Functions.php</h2>";
try {
    require_once __DIR__ . '/includes/functions.php';
    echo "<p style='color:green'>✓ Functions loaded successfully</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Functions failed: " . $e->getMessage() . "</p>";
}

// Test 3: Check if db.php loads
echo "<h2>Test 3: Database Connection</h2>";
try {
    require_once __DIR__ . '/includes/db.php';
    $db = Database::getInstance();
    if ($db->getConnection()) {
        echo "<p style='color:green'>✓ Database connected successfully</p>";
    } else {
        echo "<p style='color:red'>✗ Database connection returned null</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Database failed: " . $e->getMessage() . "</p>";
}

// Test 4: Check if mailer.php loads
echo "<h2>Test 4: Mailer.php</h2>";
try {
    require_once __DIR__ . '/includes/mailer.php';
    echo "<p style='color:green'>✓ Mailer loaded successfully</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Mailer failed: " . $e->getMessage() . "</p>";
}

// Test 5: Check if header.php loads
echo "<h2>Test 5: Header.php</h2>";
try {
    require_once __DIR__ . '/includes/header.php';
    echo "<p style='color:green'>✓ Header loaded successfully</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Header failed: " . $e->getMessage() . "</p>";
}

// Test 6: Check if footer.php loads
echo "<h2>Test 6: Footer.php</h2>";
try {
    require_once __DIR__ . '/includes/footer.php';
    echo "<p style='color:green'>✓ Footer loaded successfully</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>✗ Footer failed: " . $e->getMessage() . "</p>";
}

echo "<h2>Database Configuration</h2>";
echo "<p>DB_HOST: " . DB_HOST . "</p>";
echo "<p>DB_NAME: " . DB_NAME . "</p>";
echo "<p>DB_USER: " . DB_USER . "</p>";

echo "<h2>Instructions</h2>";
echo "<p><strong>1.</strong> Open this file in your browser: https://jpitstaffing.infinityfree.me/debug-contact.php</p>";
echo "<p><strong>2.</strong> Check which tests fail above</p>";
echo "<p><strong>3.</strong> If database fails, go to your infinityfree MySQL panel and copy the correct MySQL hostname (NOT localhost)</p>";
echo "<p><strong>4.</strong> Update DB_HOST in config.php with the correct hostname</p>";
echo "<p><strong>5.</strong> Delete this debug file after fixing</p>";

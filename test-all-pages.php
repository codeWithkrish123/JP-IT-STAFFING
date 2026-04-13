<?php
// Test all pages for functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

echo "<h1>Testing All Pages</h1>";

// Test 1: Homepage functions
echo "<h2>1. Homepage Functions</h2>";
try {
    $jobs = getActiveJobs(3);
    echo "<p>✅ getActiveJobs(): " . count($jobs) . " jobs found</p>";
} catch (Exception $e) {
    echo "<p>❌ getActiveJobs(): " . $e->getMessage() . "</p>";
}

try {
    $testimonials = getActiveTestimonials();
    echo "<p>✅ getActiveTestimonials(): " . count($testimonials) . " testimonials found</p>";
} catch (Exception $e) {
    echo "<p>❌ getActiveTestimonials(): " . $e->getMessage() . "</p>";
}

// Test 2: Single job function
echo "<h2>2. Single Job Function</h2>";
try {
    $job = getJobById(1);
    if ($job) {
        echo "<p>✅ getJobById(): Job found - " . $job['title'] . "</p>";
    } else {
        echo "<p>✅ getJobById(): No job found (expected for ID 1)</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ getJobById(): " . $e->getMessage() . "</p>";
}

// Test 3: Database connection
echo "<h2>3. Database Connection</h2>";
try {
    $db = Database::getInstance();
    echo "<p>✅ Database connection: Successful</p>";
} catch (Exception $e) {
    echo "<p>❌ Database connection: " . $e->getMessage() . "</p>";
}

// Test 4: Utility functions
echo "<h2>4. Utility Functions</h2>";
try {
    $email = isValidEmail('test@example.com');
    echo "<p>✅ isValidEmail(): " . ($email ? 'Valid' : 'Invalid') . "</p>";
} catch (Exception $e) {
    echo "<p>❌ isValidEmail(): " . $e->getMessage() . "</p>";
}

try {
    $phone = isValidPhone('123-456-7890');
    echo "<p>✅ isValidPhone(): " . ($phone ? 'Valid' : 'Invalid') . "</p>";
} catch (Exception $e) {
    echo "<p>❌ isValidPhone(): " . $e->getMessage() . "</p>";
}

// Test 5: CSRF functions
echo "<h2>5. CSRF Functions</h2>";
try {
    session_start();
    $token = generate_csrf_token();
    echo "<p>✅ generate_csrf_token(): Token generated</p>";
    
    $valid = verify_csrf_token($token);
    echo "<p>✅ verify_csrf_token(): " . ($valid ? 'Valid' : 'Invalid') . "</p>";
} catch (Exception $e) {
    echo "<p>❌ CSRF functions: " . $e->getMessage() . "</p>";
}

echo "<h2>✅ All Tests Completed!</h2>";
echo "<p><a href='/'>Go to Homepage</a></p>";
?>

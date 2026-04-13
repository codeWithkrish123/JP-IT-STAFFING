<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP is working!<br>";
echo "Database connection test...<br>";

// Test database connection
try {
    $pdo = new PDO('mysql:host=localhost;dbname=jp_it_staffing', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connection: SUCCESS!<br>";
    
    // Test if jobs table exists and has data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM jobs");
    $result = $stmt->fetch();
    echo "Jobs table found with " . $result['count'] . " records<br>";
    
} catch(PDOException $e) {
    echo "Database connection: FAILED - " . $e->getMessage() . "<br>";
    echo "Error details: " . $e->getCode() . "<br>";
}

echo "<br><a href='index.php'>Go to Homepage</a>";
?>

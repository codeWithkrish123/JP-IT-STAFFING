git push -u origin main
<?php
// Simple PHP test to check if PHP is working
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>PHP Test</h1>";
echo "<p>PHP is working!</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test if config loads
echo "<h2>Testing config.php</h2>";
if (file_exists(__DIR__ . '/config.php')) {
    echo "<p>config.php exists</p>";
    try {
        require_once __DIR__ . '/config.php';
        echo "<p style='color:green'>✓ config.php loaded</p>";
        echo "<p>SITE_URL: " . SITE_URL . "</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>✗ Error loading config.php: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color:red'>✗ config.php not found</p>";
}

// Test if includes folder exists
echo "<h2>Testing includes folder</h2>";
if (is_dir(__DIR__ . '/includes')) {
    echo "<p style='color:green'>✓ includes folder exists</p>";
    $files = scandir(__DIR__ . '/includes');
    echo "<p>Files in includes: " . implode(', ', array_diff($files, array('.', '..'))) . "</p>";
} else {
    echo "<p style='color:red'>✗ includes folder not found</p>";
}

// Test if assets folder exists
echo "<h2>Testing assets folder</h2>";
if (is_dir(__DIR__ . '/assets')) {
    echo "<p style='color:green'>✓ assets folder exists</p>";
} else {
    echo "<p style='color:red'>✗ assets folder not found</p>";
}

echo "<h2>Next Steps</h2>";
echo "<p>If this page loads, PHP is working. Check which tests failed above.</p>";
echo "<p>Upload missing folders/files to fix the issues.</p>";

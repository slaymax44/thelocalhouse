<?php
// Test database connection
echo "<h2>Database Connection Test</h2>";

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'thelocalhouse';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if tables exist
    $tables = ['categories', 'menu_items', 'gallery', 'contact_messages', 'settings'];
    
    foreach ($tables as $table) {
        $result = $conn->query("DESCRIBE $table");
        if ($result) {
            echo "<p style='color: green;'>✅ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>❌ Table '$table' missing</p>";
        }
    }
    
    // Test sample query
    $result = $conn->query("SELECT COUNT(*) as count FROM menu_items");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<p style='color: green;'>✅ Menu items count: " . $row['count'] . "</p>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<h3>Solution:</h3>";
    echo "<ol>";
    echo "<li>Make sure XAMPP Apache and MySQL are running</li>";
    echo "<li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>";
    echo "<li>Create database 'thelocalhouse' if it doesn't exist</li>";
    echo "<li>Import the database.sql file</li>";
    echo "</ol>";
}

echo "<h2>PHP Info</h2>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>MySQLi Extension: " . (extension_loaded('mysqli') ? 'Enabled' : 'Disabled') . "</p>";

echo "<hr>";
echo "<p><a href='index.php'>← Back to Website</a></p>";
?>

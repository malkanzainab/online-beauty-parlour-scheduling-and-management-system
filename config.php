<?php
$servername = "localhost";
$username = "root"; // Default for XAMPP
$password = "";     // Default for XAMPP (empty)
$dbname = "blush_bloom_db";

// Create connection (suppress warnings)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($servername, $username, $password, $dbname);
} catch (Exception $e) {
    die("<div style='padding: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>
        <h3>Database Connection Error</h3>
        <p>Unable to connect to the database. Please ensure MySQL is running in XAMPP Control Panel.</p>
        <p><strong>Error:</strong> " . $e->getMessage() . "</p>
        </div>");
}
?>
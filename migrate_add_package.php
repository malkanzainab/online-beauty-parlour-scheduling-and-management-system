<?php
// Migration script to add package column to appointments table
include 'config.php';

try {
    // Check if package column exists
    $columnCheck = $conn->query("SHOW COLUMNS FROM appointments LIKE 'package'");
    
    if ($columnCheck && $columnCheck->num_rows === 0) {
        // Add the package column after service column
        $alter_sql = "ALTER TABLE appointments ADD COLUMN package VARCHAR(255) DEFAULT NULL AFTER service";
        
        if ($conn->query($alter_sql) === TRUE) {
            echo "✓ Successfully added 'package' column to appointments table.";
        } else {
            echo "✗ Error adding column: " . $conn->error;
        }
    } else {
        echo "✓ Package column already exists.";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>

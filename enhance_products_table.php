<?php
// Migration to add new columns to products table for enhanced shop features
include 'config.php';

// Add new columns to products table
$alterations = [
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS brand VARCHAR(100) DEFAULT 'Blush & Bloom'",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS stock INT DEFAULT 100",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS rating DECIMAL(2,1) DEFAULT 4.5",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS is_new TINYINT(1) DEFAULT 0",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS on_sale TINYINT(1) DEFAULT 0",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS sale_price DECIMAL(10,2) DEFAULT NULL",
    "ALTER TABLE products ADD COLUMN IF NOT EXISTS description TEXT DEFAULT NULL"
];

echo "<h2>Enhancing Products Table...</h2>";

foreach ($alterations as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✓ " . htmlspecialchars($sql) . "</p>";
    } else {
        // Check if column already exists
        if (strpos($conn->error, 'Duplicate column') !== false) {
            echo "<p style='color:orange;'>⚠ Column already exists - skipped</p>";
        } else {
            echo "<p style='color:red;'>✗ Error: " . $conn->error . "</p>";
        }
    }
}

// Update some products with sample data
$updates = [
    "UPDATE products SET is_new = 1 WHERE id IN (13, 14, 15) LIMIT 3",
    "UPDATE products SET on_sale = 1, sale_price = price * 0.8 WHERE id IN (18, 21, 24, 27) LIMIT 4",
    "UPDATE products SET stock = 0 WHERE id = 23 LIMIT 1",
    "UPDATE products SET brand = 'Lakme' WHERE category_id = 1",
    "UPDATE products SET brand = 'Biotique' WHERE category_id = 2",
    "UPDATE products SET brand = 'Himalaya' WHERE category_id = 3"
];

echo "<h2>Updating Sample Data...</h2>";

foreach ($updates as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✓ Updated successfully</p>";
    } else {
        echo "<p style='color:red;'>✗ Error: " . $conn->error . "</p>";
    }
}

echo "<h2 style='color:green;'>✓ Migration Complete!</h2>";
echo "<p>Go back to <a href='shop.php'>Shop Page</a></p>";

$conn->close();
?>

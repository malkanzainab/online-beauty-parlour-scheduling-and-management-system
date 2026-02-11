<?php
// Migration to add Makeup category
include 'config.php';

try {
    // Check if Makeup category already exists
    $check = $conn->query("SELECT * FROM categories WHERE name = 'Makeup'");
    
    if ($check->num_rows === 0) {
        // Add Makeup category
        $sql = "INSERT INTO categories (name) VALUES ('Makeup')";
        
        if ($conn->query($sql) === TRUE) {
            echo "✓ Successfully added 'Makeup' category.<br>";
            
            // Get the new category ID
            $makeup_id = $conn->insert_id;
            
            // Update products that should be in makeup category
            $makeup_products = [
                'FLAWLESS FOUNDATION',
                'LOOSE POWDER',
                'PRO MAKEUP PRIMER',
                'HYDRATING LIP GLOSS'
            ];
            
            foreach ($makeup_products as $product) {
                $update = "UPDATE products SET category_id = $makeup_id WHERE product_name LIKE '%$product%'";
                $conn->query($update);
            }
            
            echo "✓ Updated makeup products to Makeup category.<br>";
        } else {
            echo "✗ Error: " . $conn->error;
        }
    } else {
        echo "✓ Makeup category already exists.";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>

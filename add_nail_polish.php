<?php
// Add new nail polish products
include 'config.php';

$new_products = [
    ['name' => 'SILVER SCREEN', 'price' => 299.00, 'volume' => '12ml', 'image' => 'silver_screen.JPG'],
    ['name' => 'SAND TUNES', 'price' => 249.00, 'volume' => '12ml', 'image' => 'sand_tunes.JPG'],
    ['name' => 'MARRON DREAMS', 'price' => 249.00, 'volume' => '12ml', 'image' => 'marron_dreams.JPG'],
    ['name' => 'HOLO GLITTER', 'price' => 299.00, 'volume' => '12ml', 'image' => 'holo_glitter.jpg'],
    ['name' => 'MATTE TOP COAT', 'price' => 199.00, 'volume' => '12ml', 'image' => 'matte_top.jpg'],
    ['name' => 'RED PASSION', 'price' => 199.00, 'volume' => '12ml', 'image' => 'red_polish.jpg']
];

echo "<h2 style='color: #e91e63;'>Adding New Nail Polish Products...</h2>";

foreach ($new_products as $product) {
    // Check if product already exists
    $check = $conn->query("SELECT * FROM products WHERE product_name = '{$product['name']}'");
    
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO products (category_id, product_name, price, volume, image_url) 
                VALUES (1, '{$product['name']}', {$product['price']}, '{$product['volume']}', '{$product['image']}')";
        
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>✓ Added {$product['name']} - Rs. {$product['price']}</p>";
        } else {
            echo "<p style='color: red;'>✗ Error adding {$product['name']}: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⊙ {$product['name']} already exists</p>";
    }
}

echo "<br><h3>All Done! ✨</h3>";
echo "<p><a href='shop.php' style='background: #e91e63; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>→ View Shop Page</a></p>";

$conn->close();
?>

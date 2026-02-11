<?php
// Add all JUICE and LAKME nail polish products
include 'config.php';

$new_products = [
    // JUICE Brand Nail Polishes
    ['name' => 'JUICE TEAL SPLASH', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice1.jpg'],
    ['name' => 'JUICE PINK FUSION', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice2.jpg'],
    ['name' => 'JUICE SMOKY GRAY', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice3.jpg'],
    ['name' => 'JUICE MAUVE MAGIC', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice4.jpg'],
    ['name' => 'JUICE DUSTY ROSE', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice5.jpg'],
    ['name' => 'JUICE WINE BERRY', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice6.jpg'],
    ['name' => 'JUICE CREAM DREAM', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice7.jpg'],
    ['name' => 'JUICE LAVENDER BLISS', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice8.jpg'],
    ['name' => 'JUICE SCARLET RED', 'price' => 249.00, 'volume' => '12ml', 'image' => 'juice9.jpg'],
    
    // LAKME Brand Nail Polishes
    ['name' => 'LAKME TRUE WEAR MAUVE', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme1.jpg'],
    ['name' => 'LAKME GLITTERATI RED', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme2.jpg'],
    ['name' => 'LAKME TRUE WEAR MAGENTA', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme3.jpg'],
    ['name' => 'LAKME TRUE WEAR BLUSH', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme4.jpg'],
    ['name' => 'LAKME TRUE WEAR WINE', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme5.jpg'],
    ['name' => 'LAKME ULTIMATE GLAM', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme6.jpg'],
    ['name' => 'LAKME TRUE WEAR CRIMSON', 'price' => 299.00, 'volume' => '9ml', 'image' => 'lakme7.jpg']
];

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px;'>";
echo "<h2 style='color: #e91e63; text-align: center;'>✨ Adding New Nail Polish Collection ✨</h2>";
echo "<p style='text-align: center; color: #666;'>Adding 9 JUICE + 6 LAKME products = 15 new nail polishes!</p>";
echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";

$success_count = 0;
$exists_count = 0;

foreach ($new_products as $product) {
    // Check if product already exists
    $check = $conn->query("SELECT * FROM products WHERE product_name = '{$product['name']}'");
    
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO products (category_id, product_name, price, volume, image_url) 
                VALUES (1, '{$product['name']}', {$product['price']}, '{$product['volume']}', '{$product['image']}')";
        
        if ($conn->query($sql)) {
            echo "<p style='color: green; padding: 5px; border-left: 3px solid green; padding-left: 10px;'>
                    ✓ <strong>{$product['name']}</strong> - Rs. {$product['price']} ({$product['volume']})</p>";
            $success_count++;
        } else {
            echo "<p style='color: red; padding: 5px;'>✗ Error adding {$product['name']}: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: orange; padding: 5px; border-left: 3px solid orange; padding-left: 10px;'>
                ⊙ {$product['name']} already exists</p>";
        $exists_count++;
    }
}

echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";
echo "<h3 style='color: #e91e63; text-align: center;'>Summary</h3>";
echo "<p style='text-align: center;'><strong style='color: green;'>{$success_count} products added</strong> | 
      <strong style='color: orange;'>{$exists_count} already existed</strong></p>";
echo "<div style='text-align: center; margin-top: 30px;'>
        <a href='shop.php' style='background: linear-gradient(135deg, #e91e63, #ff6ec4); 
        color: white; padding: 15px 40px; text-decoration: none; border-radius: 25px; 
        display: inline-block; font-weight: bold; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);'>
        → View Shop Page 💅</a>
      </div>";
echo "</div>";

$conn->close();
?>

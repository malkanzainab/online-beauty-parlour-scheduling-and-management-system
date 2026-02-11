<?php
// Add more makeup products
include 'config.php';

$new_makeup_products = [
    ['name' => 'MATTE FOUNDATION', 'price' => 999.00, 'volume' => '30ml', 'image' => 'foundation.jpg'],
    ['name' => 'COMPACT POWDER', 'price' => 749.00, 'volume' => '25g', 'image' => 'powder.jpg'],
    ['name' => 'HYDRATING PRIMER', 'price' => 899.00, 'volume' => '30ml', 'image' => 'primer.webp'],
    ['name' => 'GLOSSY LIP GLOSS', 'price' => 599.00, 'volume' => '8ml', 'image' => 'lipgloss.jpg'],
    ['name' => 'LUXURY LIP KIT', 'price' => 1699.00, 'volume' => '3Products', 'image' => 'lipkit.avif'],
    ['name' => 'UNDER EYE PATCHES', 'price' => 899.00, 'volume' => '30Pairs', 'image' => 'eye.webp'],
    ['name' => 'MAKEUP ESSENTIAL SET', 'price' => 4499.00, 'volume' => '8Products', 'image' => 'set.webp']
];

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px;'>";
echo "<h2 style='color: #e91e63; text-align: center;'>💄 Adding More Makeup Products 💄</h2>";
echo "<p style='text-align: center; color: #666;'>Adding 7 new premium makeup items!</p>";
echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";

$success_count = 0;
$exists_count = 0;

// First, ensure Makeup category exists
$check_cat = $conn->query("SELECT id FROM categories WHERE name = 'Makeup'");
if ($check_cat->num_rows === 0) {
    $conn->query("INSERT INTO categories (id, name) VALUES (4, 'Makeup')");
    echo "<p style='color: blue; padding: 10px; background: #e3f2fd; border-radius: 5px;'>
            ℹ️ Created 'Makeup' category</p>";
}

foreach ($new_makeup_products as $product) {
    // Check if product already exists
    $check = $conn->query("SELECT * FROM products WHERE product_name = '{$product['name']}'");
    
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO products (category_id, product_name, price, volume, image_url) 
                VALUES (4, '{$product['name']}', {$product['price']}, '{$product['volume']}', '{$product['image']}')";
        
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
        → View Shop Page 💄</a>
      </div>";
echo "</div>";

$conn->close();
?>

<?php
// Add more skincare products
include 'config.php';

$new_skincare_products = [
    ['name' => 'ARGAN OIL SERUM', 'price' => 899.00, 'volume' => '30ml', 'image' => 'argan_oli.jpeg'],
    ['name' => 'HAIR RANGE SKINCARE KIT', 'price' => 1499.00, 'volume' => '5Products', 'image' => 'hair_range.webp'],
    ['name' => 'VITAMIN C BRIGHTENING SERUM', 'price' => 1299.00, 'volume' => '30ml', 'image' => 'serum.webp'],
    ['name' => 'PREMIUM SHAMPOO & CONDITIONER SET', 'price' => 1899.00, 'volume' => '500ml', 'image' => 'shampoo&conditioner.webp'],
    ['name' => 'HAIR GROWTH CONDITIONER', 'price' => 1199.00, 'volume' => '200ml', 'image' => 'hair_growth_conditioner.webp'],
    ['name' => 'VOLUMINIZING SHAMPOO', 'price' => 1099.00, 'volume' => '250ml', 'image' => 'voluminize_shampoo.webp'],
    ['name' => 'LASTING HAIR TREATMENT', 'price' => 1399.00, 'volume' => '100ml', 'image' => 'lasting_hair.webp'],
    ['name' => 'CUTICLE NOURISHING OIL', 'price' => 499.00, 'volume' => '15ml', 'image' => 'cuticle_oil.jpg'],
    ['name' => 'GEL MANICURE KIT', 'price' => 1999.00, 'volume' => '5Products', 'image' => 'gel_kit.jpg']
];

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px;'>";
echo "<h2 style='color: #e91e63; text-align: center;'>✨ Adding More Skincare & Beauty Products ✨</h2>";
echo "<p style='text-align: center; color: #666;'>Adding 9 new premium skincare products!</p>";
echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";

$success_count = 0;
$exists_count = 0;

foreach ($new_skincare_products as $product) {
    // Check if product already exists
    $check = $conn->query("SELECT * FROM products WHERE product_name = '{$product['name']}'");
    
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO products (category_id, product_name, price, volume, image_url) 
                VALUES (2, '{$product['name']}', {$product['price']}, '{$product['volume']}', '{$product['image']}')";
        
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
        → View Shop Page 🧴</a>
      </div>";
echo "</div>";

$conn->close();
?>

<?php
// Add lipstick, eyeliner, kajal and other makeup essentials
include 'config.php';

$new_makeup_items = [
    // Lipsticks
    ['name' => 'MATTE LIPSTICK NUDE', 'price' => 599.00, 'volume' => '4g', 'image' => 'lipgloss.jpg'],
    ['name' => 'MATTE LIPSTICK RED', 'price' => 599.00, 'volume' => '4g', 'image' => 'lipkit.avif'],
    ['name' => 'LIQUID LIPSTICK PINK', 'price' => 649.00, 'volume' => '5ml', 'image' => 'lipgloss.jpg'],
    ['name' => 'SATIN LIPSTICK BERRY', 'price' => 699.00, 'volume' => '4g', 'image' => 'lipkit.avif'],
    
    // Eyeliners
    ['name' => 'WATERPROOF EYELINER BLACK', 'price' => 399.00, 'volume' => '1.5ml', 'image' => 'eye.webp'],
    ['name' => 'GEL EYELINER BROWN', 'price' => 449.00, 'volume' => '3g', 'image' => 'eye.webp'],
    ['name' => 'LIQUID EYELINER PRECISION', 'price' => 499.00, 'volume' => '2ml', 'image' => 'eye.webp'],
    
    // Kajal
    ['name' => 'SMUDGE PROOF KAJAL BLACK', 'price' => 299.00, 'volume' => '0.35g', 'image' => 'eye.webp'],
    ['name' => 'KOHL KAJAL DEEPBLACK', 'price' => 349.00, 'volume' => '0.35g', 'image' => 'eye.webp'],
    ['name' => 'WATERPROOF KAJAL PENCIL', 'price' => 399.00, 'volume' => '0.35g', 'image' => 'eye.webp'],
    
    // Other makeup essentials
    ['name' => 'MASCARA VOLUMINIZING', 'price' => 799.00, 'volume' => '8ml', 'image' => 'eye.webp'],
    ['name' => 'EYEBROW PENCIL BROWN', 'price' => 349.00, 'volume' => '1.2g', 'image' => 'eye.webp'],
    ['name' => 'COMPACT BLUSH PINK', 'price' => 599.00, 'volume' => '6g', 'image' => 'powder.jpg'],
    ['name' => 'HIGHLIGHTER GLOW', 'price' => 749.00, 'volume' => '8g', 'image' => 'powder.jpg'],
    ['name' => 'CONTOUR PALETTE', 'price' => 999.00, 'volume' => '12g', 'image' => 'set.webp'],
    ['name' => 'MAKEUP REMOVER WIPES', 'price' => 299.00, 'volume' => '25Wipes', 'image' => 'cleansing_balm.webp']
];

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px;'>";
echo "<h2 style='color: #e91e63; text-align: center;'>💄 Adding Makeup Essentials 💄</h2>";
echo "<p style='text-align: center; color: #666;'>Lipsticks • Eyeliners • Kajal • More!</p>";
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

foreach ($new_makeup_items as $product) {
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
echo "<p style='text-align: center;'>";
echo "<strong style='color: green; font-size: 18px;'>{$success_count} products added</strong><br>";
if ($exists_count > 0) {
    echo "<strong style='color: orange;'>{$exists_count} already existed</strong><br>";
}
echo "</p>";

echo "<div style='background: #f9f9f9; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4 style='color: #e91e63; margin-top: 0;'>What's New:</h4>";
echo "<ul style='color: #666;'>";
echo "<li>4 Lipsticks (Nude, Red, Pink, Berry)</li>";
echo "<li>3 Eyeliners (Black, Brown, Precision)</li>";
echo "<li>3 Kajal (Smudge Proof, Kohl, Waterproof)</li>";
echo "<li>6 Other Essentials (Mascara, Eyebrow, Blush, Highlighter, Contour, Remover)</li>";
echo "</ul>";
echo "</div>";

echo "<div style='text-align: center; margin-top: 30px;'>
        <a href='shop.php' style='background: linear-gradient(135deg, #e91e63, #ff6ec4); 
        color: white; padding: 15px 40px; text-decoration: none; border-radius: 25px; 
        display: inline-block; font-weight: bold; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);'>
        → View All Makeup Products 💋</a>
      </div>";
echo "</div>";

$conn->close();
?>

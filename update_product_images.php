<?php
// Update product images for makeup items
include 'config.php';

$image_updates = [
    // Eyeliners - use different images
    ['name' => 'WATERPROOF EYELINER BLACK', 'image' => 'primer.avif'],
    ['name' => 'GEL EYELINER BROWN', 'image' => 'foundation.jpg'],
    ['name' => 'LIQUID EYELINER PRECISION', 'image' => 'serum.webp'],
    
    // Kajal - use different images
    ['name' => 'SMUDGE PROOF KAJAL BLACK', 'image' => 'gold_serum.webp'],
    ['name' => 'KOHL KAJAL DEEPBLACK', 'image' => 'vitaminc.webp'],
    ['name' => 'WATERPROOF KAJAL PENCIL', 'image' => 'face_cream.webp'],
    
    // Other makeup items
    ['name' => 'MASCARA VOLUMINIZING', 'image' => 'facial_mask.webp'],
    ['name' => 'EYEBROW PENCIL BROWN', 'image' => 'body_scrub.jpg'],
    ['name' => 'COMPACT BLUSH PINK', 'image' => 'powder.jpg'],
    ['name' => 'HIGHLIGHTER GLOW', 'image' => 'face_wash.jpg'],
    ['name' => 'CONTOUR PALETTE', 'image' => 'set.webp'],
    ['name' => 'MAKEUP REMOVER WIPES', 'image' => 'cleansing_balm.webp']
];

echo "<div style='font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px;'>";
echo "<h2 style='color: #e91e63; text-align: center;'>🖼️ Updating Product Images 🖼️</h2>";
echo "<p style='text-align: center; color: #666;'>Changing images for makeup products</p>";
echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";

$success_count = 0;
$not_found = 0;

foreach ($image_updates as $product) {
    $sql = "UPDATE products SET image_url = '{$product['image']}' WHERE product_name = '{$product['name']}'";
    
    if ($conn->query($sql)) {
        if ($conn->affected_rows > 0) {
            echo "<p style='color: green; padding: 5px; border-left: 3px solid green; padding-left: 10px;'>
                    ✓ Updated <strong>{$product['name']}</strong> → {$product['image']}</p>";
            $success_count++;
        } else {
            echo "<p style='color: orange; padding: 5px;'>⊙ {$product['name']} - not found in database</p>";
            $not_found++;
        }
    } else {
        echo "<p style='color: red; padding: 5px;'>✗ Error updating {$product['name']}: " . $conn->error . "</p>";
    }
}

echo "<hr style='border: 1px solid #ffc0cb; margin: 20px 0;'>";
echo "<h3 style='color: #e91e63; text-align: center;'>Summary</h3>";
echo "<p style='text-align: center;'>
        <strong style='color: green; font-size: 18px;'>{$success_count} images updated</strong>";
if ($not_found > 0) {
    echo "<br><strong style='color: orange;'>{$not_found} products not found</strong>";
}
echo "</p>";

echo "<div style='text-align: center; margin-top: 30px;'>
        <a href='shop.php' style='background: linear-gradient(135deg, #e91e63, #ff6ec4); 
        color: white; padding: 15px 40px; text-decoration: none; border-radius: 25px; 
        display: inline-block; font-weight: bold; box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3);'>
        → View Updated Shop 🎨</a>
      </div>";
echo "</div>";

$conn->close();
?>

<?php
include 'config.php';

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = $product_id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        $actual_price = $product['price'];
        $display_price = $actual_price;
        $sale_percentage = 0;
        
        if ($product['on_sale'] && isset($product['sale_price']) && $product['sale_price'] > 0) {
            $display_price = $product['sale_price'];
            $sale_percentage = round((($actual_price - $display_price) / $actual_price) * 100);
        }
        ?>
        <div class="quick-view-product">
            <div class="quick-view-image">
                <img src="images/<?php echo $product['image_url']; ?>" 
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                     onerror="this.src='https://via.placeholder.com/400x400?text=Product+Image'">
                <?php if ($product['is_new']): ?>
                    <span class="badge badge-new">NEW</span>
                <?php endif; ?>
                <?php if ($product['on_sale']): ?>
                    <span class="badge badge-sale">SALE <?php echo $sale_percentage; ?>% OFF</span>
                <?php endif; ?>
            </div>
            <div class="quick-view-details">
                <?php if (isset($product['brand'])): ?>
                    <p class="qv-brand"><?php echo $product['brand']; ?></p>
                <?php endif; ?>
                <h2 class="qv-title"><?php echo strtoupper(htmlspecialchars($product['product_name'])); ?></h2>
                
                <?php if (isset($product['rating'])): ?>
                    <div class="qv-rating">
                        <?php 
                        $rating = $product['rating'];
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= floor($rating)) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($i - 0.5 <= $rating) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                        <span><?php echo number_format($rating, 1); ?>/5</span>
                    </div>
                <?php endif; ?>
                
                <div class="qv-price">
                    <?php if ($product['on_sale'] && $product['sale_price'] > 0): ?>
                        <span class="qv-original-price">₹<?php echo number_format($actual_price, 0); ?></span>
                        <span class="qv-sale-price">₹<?php echo number_format($display_price, 0); ?></span>
                    <?php else: ?>
                        <span class="qv-sale-price">₹<?php echo number_format($display_price, 0); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="qv-info">
                    <p><strong>Category:</strong> <?php echo $product['category_name']; ?></p>
                    <p><strong>Volume:</strong> <?php echo $product['volume']; ?></p>
                    <?php if (isset($product['stock'])): ?>
                        <p><strong>Availability:</strong> 
                            <?php if ($product['stock'] > 0): ?>
                                <span style="color: green;">In Stock (<?php echo $product['stock']; ?> available)</span>
                            <?php else: ?>
                                <span style="color: red;">Out of Stock</span>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
                
                <?php if (isset($product['description']) && $product['description']): ?>
                    <div class="qv-description">
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="qv-actions">
                    <?php if ($product['stock'] > 0): ?>
                        <button class="qv-add-to-cart" onclick="addToCart(<?php echo $product_id; ?>, '<?php echo addslashes($product['product_name']); ?>')">
                            <i class="fas fa-shopping-bag"></i> ADD TO BAG
                        </button>
                    <?php else: ?>
                        <button class="qv-add-to-cart" disabled style="background: #ccc; cursor: not-allowed;">
                            OUT OF STOCK
                        </button>
                    <?php endif; ?>
                    <a href="product_detail.php?id=<?php echo $product_id; ?>" class="qv-view-details">
                        <i class="fas fa-info-circle"></i> Full Details
                    </a>
                </div>
            </div>
        </div>
        <?php
    } else {
        echo '<p>Product not found.</p>';
    }
} else {
    echo '<p>Invalid product ID.</p>';
}

$conn->close();
?>

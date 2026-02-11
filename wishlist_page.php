<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

$wishlist_ids = $_SESSION['wishlist'];
?>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="shop.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="shop-page-wrapper">
    <main class="main-content" style="max-width: 1200px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1 style="font-size: 28px; font-weight: 700; color: #333;">
                <i class="fas fa-heart" style="color: #ff1493;"></i> My Wishlist
            </h1>
            <a href="shop.php" style="text-decoration: none; color: #666; font-weight: 500;">
                <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
        </div>

        <?php if (empty($wishlist_ids)): ?>
            <div style="text-align: center; padding: 80px 20px;">
                <i class="far fa-heart" style="font-size: 80px; color: #ddd; margin-bottom: 20px;"></i>
                <h2 style="color: #999; font-size: 24px; margin-bottom: 10px;">Your wishlist is empty</h2>
                <p style="color: #aaa; margin-bottom: 30px;">Start adding products you love!</p>
                <a href="shop.php" style="display: inline-block; padding: 15px 30px; background: #d63384; color: #fff; text-decoration: none; border-radius: 4px; font-weight: 600;">
                    Browse Products
                </a>
            </div>
        <?php else: ?>
            <div class="amazon-grid">
                <?php
                $ids_str = implode(',', array_map('intval', $wishlist_ids));
                $sql = "SELECT * FROM products WHERE id IN ($ids_str)";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $product_id = $row['id'];
                        
                        $actual_price = $row['price'];
                        $display_price = $actual_price;
                        $sale_badge = '';
                        
                        if ($row['on_sale'] && isset($row['sale_price']) && $row['sale_price'] > 0) {
                            $display_price = $row['sale_price'];
                            $sale_badge = '<span class="badge badge-sale">SALE</span>';
                        }
                        
                        $new_badge = $row['is_new'] ? '<span class="badge badge-new">NEW</span>' : '';
                        $out_of_stock_badge = ($row['stock'] <= 0) ? '<span class="badge badge-out">OUT OF STOCK</span>' : '';
                        $stock_class = ($row['stock'] <= 0) ? 'out-of-stock' : '';
                        ?>
                        <div class="amazon-card <?php echo $stock_class; ?>">
                            <div class="card-badges">
                                <?php echo $new_badge . $sale_badge . $out_of_stock_badge; ?>
                            </div>
                            <div class="card-actions">
                                <button class="wishlist-icon in-wishlist" 
                                        onclick="removeFromWishlist(<?php echo $product_id; ?>)"
                                        title="Remove from Wishlist">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                            <div class="img-box">
                                <a href="product_detail.php?id=<?php echo $product_id; ?>"
                                    style="display:block; width:100%; height:100%; color:inherit; text-decoration:none;">
                                    <img src="images/<?php echo $row['image_url']; ?>"
                                        onerror="this.src='https://via.placeholder.com/250x300?text=Beauty+Product'"
                                        alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                                </a>
                            </div>
                            <div class="info-box">
                                <?php if (isset($row['brand'])): ?>
                                    <p class="product-brand"><?php echo $row['brand']; ?></p>
                                <?php endif; ?>
                                <p class="product-vol"><?php echo $row['volume']; ?></p>
                                <a href="product_detail.php?id=<?php echo $product_id; ?>"
                                    style="text-decoration:none; color:inherit;">
                                    <h2 class="product-name"><?php echo strtoupper(htmlspecialchars($row['product_name'])); ?></h2>
                                </a>
                                
                                <?php if (isset($row['rating'])): ?>
                                    <div class="product-rating">
                                        <?php 
                                        $rating = $row['rating'];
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
                                        <span class="rating-number"><?php echo number_format($rating, 1); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="price-container">
                                    <?php if ($row['on_sale'] && $row['sale_price'] > 0): ?>
                                        <span class="original-price">₹<?php echo number_format($actual_price, 0); ?></span>
                                        <span class="currency-symbol">₹</span>
                                        <span class="main-price"><?php echo number_format($display_price, 0); ?></span>
                                    <?php else: ?>
                                        <span class="currency-symbol">₹</span>
                                        <span class="main-price"><?php echo number_format($display_price, 0); ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($row['stock'] > 0): ?>
                                    <button class="add-to-bag-button"
                                        onclick="addToCart(<?php echo $product_id; ?>, '<?php echo addslashes($row['product_name']); ?>')">
                                        ADD TO BAG
                                    </button>
                                <?php else: ?>
                                    <button class="add-to-bag-button" disabled style="background: #ccc; cursor: not-allowed;">
                                        OUT OF STOCK
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
    function addToCart(pId, pName) {
        fetch('cart.php?add=' + pId)
            .then(() => {
                location.href = 'shop.php?added=' + encodeURIComponent(pName);
            });
    }

    function removeFromWishlist(pId) {
        fetch('wishlist.php?remove=' + pId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
    }
</script>

<?php include 'footer.php'; ?>

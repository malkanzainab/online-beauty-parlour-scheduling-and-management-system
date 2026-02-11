<?php
include 'config.php';
include 'header.php';

// 1. Session check for AJAX/Redirect consistency
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cat_id = isset($_GET['cat']) ? intval($_GET['cat']) : null;

// Cart Notification Logic
if (isset($_GET['added'])) {
    $added_item = htmlspecialchars($_GET['added']);
    echo '<div class="cart-notification" id="cartNotify">
            <i class="fas fa-check-circle"></i>
            <span>' . $added_item . ' added to bag!</span>
          </div>';
}
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="shop.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="shop-page-wrapper">
    <aside class="sidebar">
        <div class="search-container">
            <input type="text" placeholder="Search Product" id="productSearch">
        </div>

        <div class="filter-menu">
            <?php
            $cat_sql = "SELECT * FROM categories";
            $cat_result = $conn->query($cat_sql);

            if ($cat_result && $cat_result->num_rows > 0) {
                while ($cat = $cat_result->fetch_assoc()) {
                    $cid = $cat['id'];
                    $activeCatClass = ($cat_id == $cid) ? 'active-cat' : '';
                    echo "<div class='filter-group'>
                            <div class='filter-header'>
                                <a href='shop.php?cat=$cid' class='main-category-btn $activeCatClass'>
                                    " . strtoupper($cat['name']) . "
                                </a>
                            </div>
                          </div>";
                }
            }
            ?>
        </div>
    </aside>

    <main class="main-content">
        <div class="amazon-grid">
            <?php
            // ADDED DISTINCT: This prevents the double-item issue shown in image_25c585.png
            if ($cat_id) {
                $sql = "SELECT DISTINCT * FROM products WHERE category_id = $cat_id";
            } else {
                $sql = "SELECT DISTINCT * FROM products";
            }

            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="amazon-card">
                        <div class="img-box">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>"
                                style="display:block; width:100%; height:100%; color:inherit; text-decoration:none;">
                                <img src="images/<?php echo $row['image_url']; ?>"
                                    onerror="this.src='https://via.placeholder.com/250x300?text=Beauty+Product'"
                                    alt="<?php echo htmlspecialchars($row['product_name']); ?>">
                            </a>
                        </div>
                        <div class="info-box">
                            <p class="product-vol"><?php echo $row['volume']; ?></p>
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>"
                                style="text-decoration:none; color:inherit;">
                                <h2 class="product-name"><?php echo strtoupper(htmlspecialchars($row['product_name'])); ?></h2>
                            </a>
                            <div class="price-container">
                                <span class="currency-symbol">₹</span>
                                <span class="main-price"><?php echo number_format($row['price'], 0); ?></span>
                            </div>
                            <button class="add-to-bag-button"
                                onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['product_name']); ?>')">
                                ADD TO BAG
                            </button>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%; margin-top:50px;'>No products found.</p>";
            }
            ?>
        </div>
    </main>
</div>

<script>
    // Auto-hide notification
    setTimeout(function () {
        var notify = document.getElementById("cartNotify");
        if (notify) notify.style.display = "none";
    }, 3000);

    // AJAX Add to Cart function
    function addToCart(pId, pName) {
        fetch('cart.php?add=' + pId)
            .then(() => {
                location.href = 'shop.php?added=' + encodeURIComponent(pName);
            });
    }

    // Product Search Functionality
    document.getElementById('productSearch').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const productCards = document.querySelectorAll('.amazon-card');
        
        productCards.forEach(card => {
            const productName = card.querySelector('.product-name').textContent.toLowerCase();
            const productVolume = card.querySelector('.product-vol').textContent.toLowerCase();
            
            if (productName.includes(searchTerm) || productVolume.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
<script src="script.js"></script>

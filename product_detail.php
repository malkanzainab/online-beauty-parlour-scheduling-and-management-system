<?php
include 'config.php';
include 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    echo "<div style='text-align:center; padding:50px;'>Product not found.</div>";
    include 'footer.php';
    exit();
}
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .pd-container {
        max-width: 1100px;
        margin: 50px auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        padding: 0 20px;
        font-family: 'Poppins', sans-serif;
    }

    /* Left Side - Image */
    .pd-image-box {
        border: 1px solid #eee;
        padding: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 4px;
        /* Ensure image doesn't overflow */
        min-height: 500px;
    }

    .pd-image-box img {
        max-width: 100%;
        max-height: 500px;
        object-fit: contain;
    }

    /* Right Side - Info */
    .pd-info-box {
        padding: 20px 0;
    }

    .pd-title {
        font-size: 24px;
        font-weight: 700;
        text-transform: uppercase;
        color: #333;
        margin-bottom: 30px;
        letter-spacing: 0.5px;
    }

    /* Guarantee Section */
    .guarantee-list {
        margin-bottom: 40px;
    }

    .guarantee-item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        color: #555;
        font-size: 14px;
    }

    .guarantee-item i {
        font-size: 16px;
        color: #333;
        width: 20px;
        text-align: center;
    }

    .pd-price {
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 30px;
        font-family: 'Playfair Display', serif;
        /* Optional: Use serif for price for elegance */
    }

    .add-cart-btn {
        width: 100%;
        max-width: 350px;
        padding: 15px;
        background: #fff;
        color: #333;
        border: 1px solid #333;
        text-transform: uppercase;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 2px;
        cursor: pointer;
        transition: 0.3s;
    }

    .add-cart-btn:hover {
        background: #333;
        color: #fff;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .pd-container {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .pd-image-box {
            min-height: auto;
        }
    }
</style>

<div class="pd-container">
    <div class="pd-image-box">
        <img src="images/<?php echo $product['image_url']; ?>"
            onerror="this.src='https://via.placeholder.com/400x500?text=Product+Image'"
            alt="<?php echo htmlspecialchars($product['product_name']); ?>">
    </div>

    <div class="pd-info-box">
        <h1 class="pd-title">
            <?php echo htmlspecialchars($product['product_name']); ?>
            <?php echo $product['volume']; ?>
        </h1>

        <div class="guarantee-list">
            <div class="guarantee-item">
                <i class="fas fa-sync-alt"></i>
                <span>Hassle free returns within 48hrs</span>
            </div>
            <div class="guarantee-item">
                <i class="fas fa-shield-alt"></i>
                <span>100% Original Products</span>
            </div>
            <div class="guarantee-item">
                <i class="fas fa-truck"></i>
                <span>Fast Shipping</span>
            </div>
        </div>

        <div class="pd-price">₹
            <?php echo number_format($product['price'], 0); ?>
        </div>

        <button class="add-cart-btn"
            onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['product_name']); ?>')">
            ADD TO CART
        </button>
    </div>
</div>

<script>
    // AJAX Add to Cart function
    function addToCart(pId, pName) {
        fetch('cart.php?add=' + pId)
            .then(() => {
                // Redirect to shop or show notification. 
                // For now, let's redirect to shop with msg to keep consistent with existing flow
                location.href = 'shop.php?added=' + encodeURIComponent(pName);
            });
    }
</script>

<?php include 'footer.php'; ?>
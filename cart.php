<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// --- ADD TO CART LOGIC ---
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['product_name'],
                'price' => $product['price'],
                'image' => $product['image_url'],
                'quantity' => 1
            ];
        }
    }
    echo "success";
    exit();
}

// --- REMOVE ITEM ---
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
    if (empty($_SESSION['cart']))
        header("Location: cart.php");
    exit();
}

// --- CLEAR CART ---
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

// --- UPDATE QUANTITY ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $val) {
        if ($val <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['quantity'] = intval($val);
        }
    }
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Blush & Bloom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    /* Reset header font to match other pages */
    header nav ul li a {
        font-family: inherit !important;
        font-size: 15px !important;
        font-weight: 400 !important;
    }
    
    header .logo {
        font-family: inherit !important;
        font-size: inherit !important;
    }
    
    header .book-btn {
        font-family: inherit !important;
        font-size: inherit !important;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #ffffff;
    }

    .cart-wrapper {
        max-width: 1300px;
        margin: 50px auto;
        padding: 0 30px;
    }

    /* Cart Header */
    .cart-header {
        margin-bottom: 50px;
        text-align: center;
        border-bottom: 2px solid #111;
        padding-bottom: 30px;
    }

    .cart-header h1 {
        font-size: 48px;
        letter-spacing: 3px;
        font-weight: 400;
        color: #111;
    }

    .cart-header p {
        font-size: 13px;
        color: #666;
        letter-spacing: 2px;
        margin-top: 10px;
        text-transform: uppercase;
    }

    /* Main Layout */
    .cart-container {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 60px;
    }

    /* Cart Items Section */
    .cart-items {
        background: #ffffff;
    }

    /* Product Item */
    .cart-item {
        display: flex;
        gap: 35px;
        padding: 35px 0;
        border-bottom: 1px solid #e8e8e8;
        align-items: flex-start;
    }

    .cart-item:first-child {
        padding-top: 0;
    }

    .cart-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    /* Image Section */
    .item-image-wrapper {
        flex-shrink: 0;
    }

    .cart-item img {
        width: 130px;
        height: 160px;
        object-fit: contain;
        background: #f8f8f8;
        padding: 12px;
    }

    /* Product Details */
    .item-details {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .item-name {
        font-size: 16px;
        font-weight: 500;
        color: #111;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .item-volume {
        font-size: 12px;
        color: #999;
        letter-spacing: 0.5px;
    }

    .item-variant {
        font-size: 12px;
        color: #999;
    }

    .seller-info {
        font-size: 12px;
        color: #666;
    }

    .price-section {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 6px;
    }

    .original-price {
        text-decoration: line-through;
        color: #999;
        font-size: 13px;
    }

    .selling-price {
        font-weight: 600;
        font-size: 18px;
        color: #111;
    }

    .discount-badge {
        color: #d63384;
        font-size: 12px;
        font-weight: 600;
    }

    .delivery-info {
        font-size: 12px;
        color: #666;
        margin-top: 8px;
    }

    /* Quantity Controls */
    .qty-section {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 18px;
    }

    .qty-label {
        font-size: 12px;
        color: #111;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-weight: 500;
    }

    .qty-wrapper {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        background: #fff;
    }

    .qty-btn {
        width: 35px;
        height: 35px;
        border: none;
        background: #fff;
        cursor: pointer;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #666;
        transition: 0.3s;
        font-weight: 500;
    }

    .qty-btn:hover {
        background: #f5f5f5;
    }

    .qty-input {
        width: 45px;
        height: 35px;
        border: none;
        text-align: center;
        font-size: 14px;
        background: #fff;
        border-left: 1px solid #ddd;
        border-right: 1px solid #ddd;
    }

    /* Action Buttons */
    .item-actions {
        display: flex;
        gap: 30px;
        margin-top: 18px;
        font-size: 12px;
    }

    .action-btn {
        background: none;
        border: none;
        color: #111;
        cursor: pointer;
        font-weight: 500;
        letter-spacing: 1px;
        transition: 0.3s;
        padding: 0;
        text-transform: uppercase;
    }

    .action-btn:hover {
        color: #d63384;
    }

    .remove-btn:hover {
        color: #d63384;
    }

    /* Checkout Button */
    .checkout-btn {
        display: block;
        width: 100%;
        background: #111;
        color: #fff;
        border: 1px solid #111;
        padding: 16px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        text-align: center;
        margin-top: 40px;
    }

    .checkout-btn:hover {
        background: #fff;
        color: #111;
    }

    /* Right Sidebar - Cart Summary */
    .price-details {
        background: #ffffff;
        padding: 0;
        height: fit-content;
        position: sticky;
        top: 120px;
    }

    .price-header {
        font-size: 12px;
        font-weight: 600;
        color: #111;
        margin-bottom: 25px;
        letter-spacing: 2px;
        text-transform: uppercase;
        border-bottom: 2px solid #111;
        padding-bottom: 15px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #666;
        margin-bottom: 16px;
    }

    .price-row .label {
        color: #666;
    }

    .price-row .value {
        color: #111;
        font-weight: 500;
    }

    .price-row.discount .value {
        color: #d63384;
    }

    .price-row.total {
        font-weight: 600;
        color: #111;
        font-size: 14px;
        border-top: 2px solid #111;
        padding-top: 16px;
        margin-bottom: 0;
    }

    /* Empty Cart */
    .empty-cart {
        text-align: center;
        padding: 100px 20px;
    }

    .empty-cart h3 {
        font-size: 28px;
        color: #111;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .empty-cart p {
        color: #666;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .continue-shopping {
        display: inline-block;
        background: #111;
        color: #fff;
        border: 1px solid #111;
        padding: 12px 40px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        transition: 0.3s;
    }

    .continue-shopping:hover {
        background: #fff;
        color: #111;
    }

    @media (max-width: 768px) {
        .cart-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .price-details {
            position: static;
            top: auto;
        }

        .cart-item {
            gap: 20px;
        }

        .item-image-wrapper img {
            width: 100px;
            height: 130px;
        }
    }
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="cart-wrapper">
    <!-- Cart Header -->
    <div class="cart-header">
        <h1>SHOPPING BAG</h1>
        <p><?php echo empty($_SESSION['cart']) ? 'Empty' : count($_SESSION['cart']) . ' Item(s)'; ?></p>
    </div>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form method="POST" action="cart.php" id="cartForm">
            <div class="cart-container">
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php
                    $grand_total = 0;
                    $total_discount = 0;
                    foreach ($_SESSION['cart'] as $id => $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $grand_total += $subtotal;
                        $discount_percent = 20;
                        $discount = ($item['price'] * $discount_percent / 100) * $item['quantity'];
                        $total_discount += $discount;
                        $original_price = $item['price'] / (1 - $discount_percent / 100);
                        ?>
                        <div class="cart-item">
                            <!-- Image Section -->
                            <div class="item-image-wrapper">
                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                    onerror="this.src='https://via.placeholder.com/130x160?text=Product'">
                            </div>

                            <!-- Product Details Section -->
                            <div class="item-details">
                                <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                
                                <div class="item-volume">50 ML</div>

                                <div class="seller-info">Seller: Beauty Hub</div>

                                <div class="price-section">
                                    <span class="original-price">₹<?php echo number_format(round($original_price)); ?></span>
                                    <span class="selling-price">₹<?php echo number_format($item['price']); ?></span>
                                    <span class="discount-badge"><?php echo $discount_percent; ?>% Off</span>
                                </div>

                                <div class="delivery-info">Delivery in 2-3 days</div>

                                <!-- Quantity Controls -->
                                <div class="qty-section">
                                    <span class="qty-label">Qty:</span>
                                    <div class="qty-wrapper">
                                        <button type="button" class="qty-btn"
                                            onclick="updateQty(<?php echo $id; ?>, -1)">−</button>

                                        <input type="text" name="qty[<?php echo $id; ?>]" id="qty_<?php echo $id; ?>"
                                            value="<?php echo $item['quantity']; ?>" class="qty-input" readonly>

                                        <button type="button" class="qty-btn"
                                            onclick="updateQty(<?php echo $id; ?>, 1)">+</button>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="item-actions">
                                    <a href="cart.php?remove=<?php echo $id; ?>" class="action-btn remove-btn">REMOVE</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Price Details Sidebar -->
                <div class="price-details">
                    <div class="price-header">Order Summary</div>

                    <div class="price-row">
                        <span class="label">Subtotal</span>
                        <span class="value">₹<?php echo number_format($grand_total); ?></span>
                    </div>

                    <div class="price-row discount">
                        <span class="label">Discount</span>
                        <span class="value">− ₹<?php echo number_format(round($total_discount)); ?></span>
                    </div>

                    <div class="price-row">
                        <span class="label">Shipping</span>
                        <span class="value">FREE</span>
                    </div>

                    <div class="price-row total">
                        <span class="label">Total</span>
                        <span class="value">₹<?php echo number_format(round($grand_total - $total_discount)); ?></span>
                    </div>

                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                </div>
            </div>
        </form>

    <?php else: ?>
        <div class="empty-cart">
            <h3>Your Bag is Empty</h3>
            <p>Add some beauty products to get started</p>
            <a href="shop.php" class="continue-shopping">START SHOPPING</a>
        </div>
    <?php endif; ?>
</div>

<script>
    let isSubmitting = false;

    function updateQty(id, change) {
        // Prevent multiple submissions
        if (isSubmitting) return;
        
        let input = document.getElementById('qty_' + id);
        let currentVal = parseInt(input.value);
        let newVal = currentVal + change;

        if (newVal >= 1) {
            input.value = newVal;
            isSubmitting = true;
            document.getElementById('cartForm').submit();
        }
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>
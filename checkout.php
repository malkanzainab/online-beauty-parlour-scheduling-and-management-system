<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
include 'header.php';

// Redirect to shop if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: shop.php");
    exit();
}

$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}
?>

<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
<style>
    .checkout-container {
        max-width: 1100px;
        margin: 50px auto;
        display: flex;
        gap: 50px;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
    }
    .checkout-form { flex: 2; }
    .order-summary { 
        flex: 1; 
        background: #f9f9f9; 
        padding: 30px; 
        border-radius: 4px;
        height: fit-content;
    }
    .checkout-title {
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 20px;
        margin-bottom: 30px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 12px; text-transform: uppercase; margin-bottom: 8px; color: #666; }
    .form-group input, .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 0; /* Minimalist square look */
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        font-size: 14px;
    }
    .summary-total {
        border-top: 1px solid #ddd;
        padding-top: 15px;
        margin-top: 15px;
        font-weight: bold;
        font-size: 18px;
    }
    .payment-methods {
    display: flex;
    flex-direction: column;
    margin-top: 10px;
}

.payment-option {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Pushes text left and radio right */
    padding: 20px 0;
    border-bottom: 1px solid #eee; /* Light divider like your sidebar */
    cursor: pointer;
}

.payment-details {
    display: flex;
    align-items: center;
    gap: 15px;
}

.payment-details i {
    font-size: 18px;
    color: #333;
    width: 25px; 
}

.payment-details span {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1.5px; /* Matches your product name styling */
    color: #000;
}

/* Match the pink accent from your Skincare category */
.payment-option input[type="radio"] {
    accent-color: #ff69b4; 
    width: 18px;
    height: 18px;
    cursor: pointer;
}
    .place-order-btn {
        width: 100%;
        background: #000;
        color: #fff;
        border: none;
        padding: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
        cursor: pointer;
        margin-top: 20px;
        transition: 0.3s;
    }
    .place-order-btn:hover { background: #333; }
</style>

<div class="checkout-container">
    <div class="checkout-form">
        <h2 class="checkout-title">Shipping Details</h2>
        <form action="process_order.php" method="POST">
            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>First Name</label>
                    <input type="text" name="fname" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Last Name</label>
                    <input type="text" name="lname" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Full Address</label>
                <input type="text" name="address" required>
            </div>

            <div style="display: flex; gap: 20px;">
                <div class="form-group" style="flex: 1;">
                    <label>City</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label>Pincode</label>
                    <input type="text" name="pincode" required>
                </div>
            </div>

          <h2 class="checkout-title" style="margin-top: 40px;">Payment Method</h2>

<div class="payment-methods">
    <label class="payment-option">
        <div class="payment-details">
            <i class="fas fa-money-bill-wave"></i>
            <span>Cash on Delivery</span>
        </div>
        <input type="radio" name="payment_method" value="COD" checked onclick="toggleQR(false)">
    </label>

    <label class="payment-option">
        <div class="payment-details">
            <i class="fas fa-qrcode"></i>
            <span>UPI / Google Pay / PhonePe</span>
        </div>
        <input type="radio" name="payment_method" value="UPI" onclick="toggleQR(true)">
    </label>

    <div id="upi-qr-container" style="display: none; text-align: center; padding: 20px; border: 1px dashed #ff69b4; margin-top: 15px;">
        <p style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">Scan to Pay: <strong>BLUSH & BLOOM</strong></p>
        <img src="images/QR.jpg" alt="Blush & Bloom UPI QR" style="width: 200px; height: auto; margin-bottom: 10px;">
        <p style="font-size: 11px; color: #888;">Please complete the payment and click 'Complete Purchase' below.</p>
    </div>
</div>

<script>
function toggleQR(show) {
    const qrBox = document.getElementById('upi-qr-container');
    qrBox.style.display = show ? 'block' : 'none';
}
</script>

            <button type="submit" class="place-order-btn">Complete Purchase</button>
        </form>
    </div>

    <div class="order-summary">
        <h2 class="checkout-title">Your Order</h2>
        <?php foreach ($_SESSION['cart'] as $item): ?>
            <div class="summary-item">
                <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                <span>₹<?php echo number_format($item['price'] * $item['quantity'], 0); ?></span>
            </div>
        <?php endforeach; ?>

        <div class="summary-item">
            <span>Shipping</span>
            <span style="color: green;">FREE</span>
        </div>

        <div class="summary-total">
            <span>Total</span>
            <span>₹<?php echo number_format($grand_total, 0); ?></span>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
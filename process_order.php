<?php
session_start();
include 'config.php';
include 'header.php';

// 1. Process the Order Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    // Collect data from Checkout Form
    $fullname = $conn->real_escape_string($_POST['fname'] . ' ' . $_POST['lname']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $pincode = $conn->real_escape_string($_POST['pincode']);
    $payment = $conn->real_escape_string($_POST['payment_method']);
    
    // Calculate Grand Total
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $grand_total += $item['price'] * $item['quantity'];
    }

    // Insert into Orders Table
    $sql = "INSERT INTO orders (customer_name, email, address, city, pincode, payment_method, total_price) 
            VALUES ('$fullname', '$email', '$address', '$city', '$pincode', '$payment', '$grand_total')";

    if ($conn->query($sql)) {
        $order_id = $conn->insert_id;
        // Clear the cart session after successful order
        unset($_SESSION['cart']);
        $success = true;
    } else {
        $success = false;
        $error_msg = "Database Error: " . $conn->error;
    }
} else {
    header("Location: shop.php");
    exit();
}
?>

<style>
    .confirmation-container {
        max-width: 600px;
        margin: 100px auto;
        text-align: center;
        font-family: 'Inter', sans-serif;
        padding: 40px;
        border: 1px solid #eee;
    }
    .status-icon {
        font-size: 60px;
        color: #ff69b4; /* Your signature pink */
        margin-bottom: 20px;
    }
    .confirmation-title {
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 24px;
        margin-bottom: 15px;
    }
    .order-details {
        background: #fdfdfd;
        padding: 20px;
        margin: 30px 0;
        border-radius: 4px;
        font-size: 14px;
        line-height: 1.8;
        color: #555;
    }
    .home-btn {
        display: inline-block;
        background: #000;
        color: #fff;
        padding: 15px 40px;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 12px;
        transition: 0.3s;
    }
    .home-btn:hover {
        background: #333;
    }
</style>

<div class="confirmation-container">
    <?php if ($success): ?>
        <div class="status-icon"><i class="fas fa-check-circle"></i></div>
        <h1 class="confirmation-title">Order Confirmed</h1>
        <p>Thank you for shopping with Blush & Bloom!</p>
        
        <div class="order-details">
            <strong>Order ID:</strong> #<?php echo $order_id; ?><br>
            <strong>Customer:</strong> <?php echo $fullname; ?><br>
            <strong>Payment Method:</strong> <?php echo $payment; ?><br>
            <strong>Total Amount:</strong> ₹<?php echo number_format($grand_total, 0); ?>
        </div>
        
        <p style="margin-bottom: 30px; font-size: 13px; color: #888;">
            A confirmation email has been sent to <?php echo $email; ?>.
        </p>
        <a href="shop.php" class="home-btn">Continue Shopping</a>
    <?php else: ?>
        <div class="status-icon" style="color: #ff0000;"><i class="fas fa-times-circle"></i></div>
        <h1 class="confirmation-title">Order Failed</h1>
        <p>We encountered an issue while processing your order.</p>
        <p><?php echo $error_msg; ?></p>
        <a href="checkout.php" class="home-btn">Try Again</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
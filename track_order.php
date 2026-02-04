<?php
include 'config.php';
include 'header.php';
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
$search_results = [];
$error = "";

if (isset($_POST['track_order'])) {
    $search = $conn->real_escape_string($_POST['order_input']);
    
    // Search by Order ID or Email
    // If input is numeric, assume Order ID. Otherwise, Email.
    if (is_numeric($search)) {
        $sql = "SELECT * FROM orders WHERE id = '$search'";
    } else {
        $sql = "SELECT * FROM orders WHERE email = '$search' ORDER BY id DESC";
    }

    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    } else {
        $error = "No orders found with those details.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Track Your Order | Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .track-hero {
            background: #fdfaf7; /* Cream background */
            padding: 80px 20px;
            text-align: center;
        }
        .track-box {
            background: #fff;
            max-width: 500px;
            margin: 30px auto;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            border-radius: 8px;
        }
        .track-input {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .status-card {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            border: 1px solid #eee;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid #d63384; /* Signature Pink */
        }
        /* Status Steps Visual */
        .status-steps {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .step-dot {
            height: 8px;
            width: 30px;
            background: #eee;
            border-radius: 4px;
        }
        .step-dot.active { background: #27ae60; }
        
        @media (max-width: 768px) {
            .status-card { flex-direction: column; text-align: center; gap: 20px; }
        }
    </style>
</head>
<body>

<section class="track-hero">
    <h1 class="serif-title">Track Your Order</h1>
    <p style="color: #666; margin-bottom: 30px;">Enter your Order ID or Email Address to check delivery status.</p>

    <div class="track-box">
        <form method="POST">
            <input type="text" name="order_input" class="track-input" placeholder="e.g. 15 or jane@example.com" required>
            <button type="submit" name="track_order" class="book-now-btn">CHECK STATUS</button>
        </form>
        <?php if($error): ?>
            <p style="color: #d9534f; margin-top: 15px; font-size: 13px;"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>
</section>

<?php if(!empty($search_results)): ?>
<section class="container" style="padding-bottom: 80px;">
    <?php foreach($search_results as $order): 
        // FIX: Check if 'status' key exists, otherwise default to 'Processing'
        $status = isset($order['status']) ? $order['status'] : 'Processing';
        
        // Determine progress for visual bars
        $progress = 1; // Default Processing
        if($status == 'Shipped') $progress = 2;
        if($status == 'Delivered') $progress = 3;
        if($status == 'Cancelled') $progress = 0;
    ?>
    <div class="status-card">
        <div>
            <h3 style="margin-bottom: 5px; font-family: 'Playfair Display';">Order #<?php echo $order['id']; ?></h3>
            <p style="font-size: 13px; color: #888;">Placed on: <?php echo date('M d, Y', strtotime($order['order_date'])); ?></p>
            <p style="font-size: 14px; margin-top: 5px;">Total: <strong>₹<?php echo number_format($order['total_price'], 0); ?></strong></p>
        </div>

        <div style="text-align: right; min-width: 200px;">
            <span style="
                display: inline-block;
                padding: 6px 15px;
                background: <?php echo ($status == 'Cancelled') ? '#fce8e7' : '#e8f5e9'; ?>;
                color: <?php echo ($status == 'Cancelled') ? '#d9534f' : '#27ae60'; ?>;
                font-weight: bold;
                font-size: 12px;
                border-radius: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
            ">
                <?php echo $status; ?>
            </span>

            <?php if($status != 'Cancelled'): ?>
            <div class="status-steps">
                <div class="step-dot <?php echo ($progress >= 1) ? 'active' : ''; ?>" title="Processing"></div>
                <div class="step-dot <?php echo ($progress >= 2) ? 'active' : ''; ?>" title="Shipped"></div>
                <div class="step-dot <?php echo ($progress >= 3) ? 'active' : ''; ?>" title="Delivered"></div>
            </div>
            <p style="font-size: 11px; color: #aaa; margin-top: 5px;">
                <?php 
                if($progress == 1) echo "We are packing your order.";
                if($progress == 2) echo "Your order is on the way.";
                if($progress == 3) echo "Package delivered.";
                ?>
            </p>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
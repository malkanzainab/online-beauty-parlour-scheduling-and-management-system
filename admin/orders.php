<?php
include 'config.php';

// --- ENSURE STATUS COLUMN EXISTS ---
$status_column_check = $conn->query("SHOW COLUMNS FROM orders LIKE 'status'");
if ($status_column_check && $status_column_check->num_rows === 0) {
    $conn->query("ALTER TABLE orders ADD COLUMN status VARCHAR(50) DEFAULT 'Processing'");
}

// --- STATUS UPDATE LOGIC ---
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = isset($_POST['status']) ? trim($_POST['status']) : '';

    $allowed_statuses = ['Processing', 'Shipped', 'Delivered', 'Cancelled'];
    if (!in_array($new_status, $allowed_statuses, true)) {
        $new_status = 'Processing';
    }

    $update_stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param('si', $new_status, $order_id);
        if ($update_stmt->execute()) {
            $update_stmt->close();
            header("Location: orders.php?msg=updated");
            exit();
        }
        $update_stmt->close();
    }

    echo "Error updating status: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Customer Orders | Blush & Bloom Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="logo">ADMIN PANEL</div>

            <a href="dashboard.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="appointments.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Appointments
            </a>

            <a href="products.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                <i class="fas fa-spa"></i> Manage Shop
            </a>

            <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-bag"></i> Customer Orders
            </a>


            <a href="customers.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Clients (CRM)
            </a>

            <hr style="border:0; border-top:1px solid #222; margin: 20px 30px;">

            <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
            <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </aside>

        <main class="main-content">
            <h1 class="section-title">Order Management</h1>

            <div class="inventory-container">
                <h3 style="font-family: 'Playfair Display'; margin-bottom: 20px;">Recent Orders</h3>

                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Current Status</th>
                            <th>Update Action</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM orders ORDER BY order_date DESC";
                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                $current_status = !empty($row['status']) ? $row['status'] : 'Processing';
                                ?>
                                <tr>
                                    <td style="color: #888;">#<?php echo $row['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['customer_name']); ?></strong><br>
                                        <span style="font-size: 11px;"><?php echo htmlspecialchars($row['city']); ?></span>
                                    </td>
                                    <td style="font-weight: 600;">₹<?php echo number_format($row['total_price'], 0); ?></td>
                                    <td><span class="cat-tag"><?php echo $row['payment_method']; ?></span></td>

                                    <td style="color: #d63384; font-weight: bold; font-size: 12px; text-transform: uppercase;">
                                        <?php echo $current_status; ?>
                                    </td>

                                    <td>
                                        <form action="" method="POST" style="display:flex; gap: 5px;">
                                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                            <select name="status"
                                                style="padding: 5px; border: 1px solid #ddd; font-size: 12px; border-radius: 4px;">
                                                <option value="Processing" <?php if ($current_status == 'Processing')
                                                    echo 'selected'; ?>>Processing</option>
                                                <option value="Shipped" <?php if ($current_status == 'Shipped')
                                                    echo 'selected'; ?>>Shipped</option>
                                                <option value="Delivered" <?php if ($current_status == 'Delivered')
                                                    echo 'selected'; ?>>Delivered</option>
                                                <option value="Cancelled" <?php if ($current_status == 'Cancelled')
                                                    echo 'selected'; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="update_status"
                                                style="background: #333; color: #fff; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                    </td>

                                    <td>
                                        <button class="btn-action"
                                            onclick="alert('Shipping Address:\n<?php echo addslashes($row['address']); ?>\n<?php echo addslashes($row['city']); ?> - <?php echo addslashes($row['pincode']); ?>')">
                                            VIEW ADDRESS
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 40px;">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>
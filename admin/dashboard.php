<?php 
// FIX: Point to the new config file (NOT admin_config.php)
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard | Blush & Bloom Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
    
    <style>
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 30px; margin-top: 40px; }
        .dash-card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .dash-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .dash-header h3 { font-family: 'Playfair Display'; font-size: 20px; color: #333; margin: 0; }
        .view-all { font-size: 12px; text-transform: uppercase; color: #d63384; font-weight: bold; text-decoration: none; }
        .mini-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .mini-table th { text-align: left; color: #888; font-weight: 500; padding: 10px 0; border-bottom: 1px solid #eee; }
        .mini-table td { padding: 12px 0; border-bottom: 1px solid #f9f9f9; color: #555; }
        .status-dot { height: 8px; width: 8px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>

<div class="admin-wrapper">
    
    <aside class="sidebar">
        <div class="logo">ADMIN PANEL</div>
        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="appointments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Appointments</a>
        <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>"><i class="fas fa-spa"></i> Manage Shop</a>
        <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>"><i class="fas fa-shopping-bag"></i> Customer Orders</a>
        <a href="customers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Clients (CRM)</a>
        <hr style="border:0; border-top:1px solid #222; margin: 20px 30px;">
        <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
        <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </aside>

    <main class="main-content">
        <h1 class="section-title">Business Overview</h1>
        
        <div class="stat-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <p>Appointments</p>
                <h2><?php echo $conn->query("SELECT id FROM appointments")->num_rows; ?></h2>
            </div>
            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <p>Total Orders</p>
                <h2><?php echo $conn->query("SELECT id FROM orders")->num_rows; ?></h2>
            </div>
            <div class="stat-card">
                <i class="fas fa-coins"></i>
                <p>Total Revenue</p>
                <h2>₹<?php 
                    $rev = $conn->query("SELECT SUM(total_price) as total FROM orders")->fetch_assoc();
                    echo number_format($rev['total'] ?? 0, 0); 
                ?></h2>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dash-card">
                <div class="dash-header">
                    <h3>Recent Orders</h3>
                    <a href="orders.php" class="view-all">View All</a>
                </div>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
                        if($orders && $orders->num_rows > 0):
                            while($o = $orders->fetch_assoc()):
                                $status = isset($o['status']) ? $o['status'] : 'Processing';
                                $color = ($status == 'Delivered') ? '#27ae60' : (($status == 'Cancelled') ? '#d9534f' : '#f0ad4e');
                        ?>
                        <tr>
                            <td>#<?php echo $o['id']; ?></td>
                            <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
                            <td><span class="status-dot" style="background:<?php echo $color; ?>"></span><?php echo $status; ?></td>
                            <td style="font-weight:bold;">₹<?php echo number_format($o['total_price']); ?></td>
                        </tr>
                        <?php endwhile; else: echo "<tr><td colspan='4'>No recent orders.</td></tr>"; endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="dash-card">
                <div class="dash-header">
                    <h3>Upcoming Appointments</h3>
                    <a href="appointments.php" class="view-all">View All</a>
                </div>
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $appts = $conn->query("SELECT * FROM appointments WHERE date >= CURDATE() ORDER BY date ASC LIMIT 5");
                        if($appts && $appts->num_rows > 0):
                            while($a = $appts->fetch_assoc()):
                                $status = isset($a['status']) ? $a['status'] : 'Pending';
                                $color = ($status == 'Confirmed') ? '#27ae60' : (($status == 'Completed') ? '#888' : '#f0ad4e');
                        ?>
                        <tr>
                            <td><?php echo date('M d', strtotime($a['date'])); ?></td>
                            <td><?php echo htmlspecialchars($a['name']); ?></td>
                            <td><?php echo htmlspecialchars($a['service']); ?></td>
                            <td><span class="status-dot" style="background:<?php echo $color; ?>"></span><?php echo $status; ?></td>
                        </tr>
                        <?php endwhile; 
                        else: echo "<tr><td colspan='4'>No upcoming appointments.</td></tr>";
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
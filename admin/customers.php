<?php
// FIX: Include the correct config file
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Client CRM | Blush & Bloom Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        .crm-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .search-crm {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 300px;
            font-family: 'Poppins', sans-serif;
        }

        .vip-badge {
            background: #fff8e1;
            color: #f39c12;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid #ffe0b2;
            margin-left: 8px;
            vertical-align: middle;
        }

        .btn-history {
            background: #333;
            color: #fff;
            padding: 6px 12px;
            text-decoration: none;
            font-size: 11px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            cursor: pointer;
            border: none;
        }

        .btn-history:hover {
            background: #d63384;
        }
    </style>
</head>

<body>

    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="logo">ADMIN PANEL</div>
            <a href="dashboard.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>"><i
                    class="fas fa-th-large"></i> Dashboard</a>
            <a href="appointments.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>"><i
                    class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="products.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>"><i
                    class="fas fa-spa"></i> Manage Shop</a>
            <a href="orders.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>"><i
                    class="fas fa-shopping-bag"></i> Customer Orders</a>
            <a href="customers.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>"><i
                    class="fas fa-users"></i> Clients (CRM)</a>
            <hr style="border:0; border-top:1px solid #222; margin: 20px 30px;">
            <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
            <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </aside>

        <main class="main-content">
            <h1 class="section-title">Client Management</h1>

            <div class="inventory-container">

                <div class="crm-header">
                    <div>
                        <h3 style="font-family: 'Playfair Display'; margin: 0;">Registered Customers</h3>
                        <p style="font-size: 13px; color: #888; margin-top: 5px;">View your most loyal clients and their
                            activity.</p>
                    </div>
                    <form method="GET">
                        <input type="text" name="search" class="search-crm"
                            placeholder="Search by name, email or city..."
                            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                        <button type="submit"
                            style="background: #d63384; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer;">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Client Details</th>
                            <th>Contact Info</th>
                            <th>Location</th>
                            <th>Lifetime Spend</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

                        // Advanced Query: Group by Email, Filter by Search, Order by Spend
                        $sql = "SELECT customer_name, email, city, SUM(total_price) as total_spent, MAX(order_date) as last_seen, COUNT(id) as total_orders
                            FROM orders 
                            WHERE customer_name LIKE '%$search%' OR email LIKE '%$search%' OR city LIKE '%$search%'
                            GROUP BY email 
                            ORDER BY total_spent DESC";

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                $is_vip = ($row['total_spent'] > 5000);
                                ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div
                                                style="width: 35px; height: 35px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-weight: bold; color: #555;">
                                                <?php echo strtoupper(substr($row['customer_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong style="text-transform: uppercase; color: #333; font-size: 14px;">
                                                    <?php echo htmlspecialchars($row['customer_name']); ?>
                                                </strong>
                                                <?php if ($is_vip): ?>
                                                    <span class="vip-badge"><i class="fas fa-crown"></i> VIP</span>
                                                <?php endif; ?>
                                                <div style="font-size: 11px; color: #999; margin-top: 2px;">
                                                    Last seen: <?php echo date('M d, Y', strtotime($row['last_seen'])); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"
                                            style="color: #666; text-decoration: none; font-size: 13px;">
                                            <?php echo htmlspecialchars($row['email']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span
                                            style="background: #f4f4f4; padding: 4px 10px; border-radius: 15px; font-size: 12px; color: #555;">
                                            <i class="fas fa-map-marker-alt" style="color: #d63384; font-size: 10px;"></i>
                                            <?php echo htmlspecialchars($row['city']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-size: 15px; font-weight: bold; color: #333;">
                                            ₹<?php echo number_format($row['total_spent'], 0); ?>
                                        </div>
                                        <div style="font-size: 11px; color: #888;">
                                            <?php echo $row['total_orders']; ?> Orders
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn-history"
                                            onclick="alert('Client History:\nName: <?php echo $row['customer_name']; ?>\nTotal Orders: <?php echo $row['total_orders']; ?>\nTotal Spend: ₹<?php echo $row['total_spent']; ?>')">
                                            View Profile
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 40px; color: #888;">No clients found
                                    matching your search.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>
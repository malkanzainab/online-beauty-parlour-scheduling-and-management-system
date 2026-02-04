<?php 
include 'admin_config.php'; 
?>
<div class="admin-container">
    <div class="main-panel">
        <h1 class="serif-title">Business Analytics</h1>
        
        <div class="stat-grid" style="margin-bottom: 40px;">
            <div class="stat-card">
                <i class="fas fa-crown" style="color: gold;"></i>
                <p>Best Selling Product</p>
                <?php 
                // Logic: In a full system, you'd join with an order_items table. 
                // For this version, we'll show the highest priced product currently in stock as a placeholder.
                $top_p = $conn->query("SELECT product_name FROM products ORDER BY price DESC LIMIT 1")->fetch_assoc();
                ?>
                <h3 style="margin-top:10px; font-size: 18px;"><?php echo strtoupper($top_p['product_name']); ?></h3>
            </div>

            <div class="stat-card">
                <i class="fas fa-star" style="color: #ff69b4;"></i>
                <p>Most Booked Service</p>
                <?php 
                $top_s = $conn->query("SELECT service, COUNT(*) as count FROM appointments GROUP BY service ORDER BY count DESC LIMIT 1")->fetch_assoc();
                ?>
                <h3 style="margin-top:10px; font-size: 18px;"><?php echo strtoupper($top_s['service']); ?></h3>
            </div>

            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <p>Avg. Order Value</p>
                <?php 
                $avg = $conn->query("SELECT AVG(total_price) as average FROM orders")->fetch_assoc();
                ?>
                <h2 style="font-size: 28px;">₹<?php echo number_format($avg['average'], 0); ?></h2>
            </div>
        </div>

        <div style="display: flex; gap: 30px;">
            <div style="flex: 1; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid #eee;">
                <h3 style="margin-bottom: 20px; font-family: 'Playfair Display';">Service Demand</h3>
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #eee;">
                            <th style="padding: 10px;">Service</th>
                            <th style="padding: 10px;">Bookings</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $services = $conn->query("SELECT service, COUNT(*) as qty FROM appointments GROUP BY service ORDER BY qty DESC");
                        while($s = $services->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #f9f9f9;">
                            <td style="padding: 10px;"><?php echo $s['service']; ?></td>
                            <td style="padding: 10px; font-weight: bold;"><?php echo $s['qty']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div style="flex: 1; background: #fff; padding: 25px; border-radius: 8px; border: 1px solid #eee;">
                <h3 style="margin-bottom: 20px; font-family: 'Playfair Display';">Recent Revenue</h3>
                <?php 
                $recent_sales = $conn->query("SELECT order_date, total_price FROM orders ORDER BY order_date DESC LIMIT 5");
                while($sale = $recent_sales->fetch_assoc()): ?>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #f9f9f9;">
                    <span style="color: #888; font-size: 13px;"><?php echo date('M d, H:i', strtotime($sale['order_date'])); ?></span>
                    <span style="font-weight: bold; color: green;">+₹<?php echo number_format($sale['total_price'], 0); ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
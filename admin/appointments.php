<?php
// FIX: Include the correct config file name
include 'config.php';

// --- STATUS LOGIC ---
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    $new_status = '';

    if ($action == 'confirm') {
        $new_status = 'Confirmed';
    } elseif ($action == 'complete') {
        $new_status = 'Completed';
    } elseif ($action == 'cancel') {
        $new_status = 'Cancelled';
    }

    if ($new_status) {
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $id);
        $stmt->execute();
        // Redirect back to this file
        header("Location: appointments.php?msg=updated");
        exit();
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM appointments WHERE id = $id");
    header("Location: appointments.php?msg=deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Booking Management | Blush & Bloom Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* MATCHING BUTTON STYLES FROM PHOTO */
        .btn-status {
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        /* Accept Button (Blue/Green border) */
        .btn-accept {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-color: #2e7d32;
        }

        .btn-accept:hover {
            background-color: #2e7d32;
            color: #fff;
        }

        /* Complete Button (Green border) */
        .btn-complete {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-color: #2e7d32;
        }

        .btn-complete:hover {
            background-color: #2e7d32;
            color: #fff;
        }

        /* Reject 'x' (Red icon) */
        .btn-reject {
            color: #d32f2f;
            font-size: 14px;
            margin: 0 10px;
        }

        /* Trash Icon */
        .btn-delete {
            color: #d32f2f;
            font-size: 14px;
        }

        .status-badge {
            min-width: 90px;
            text-align: center;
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
            <h1 class="section-title">Booking Management</h1>

            <div class="inventory-container">
                <h3 style="font-family: 'Playfair Display'; margin-bottom: 20px;">Upcoming Appointments</h3>

                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>DATE</th>
                            <th>CLIENT DETAILS</th>
                            <th>SERVICE</th>
                            <th>BRANCH</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM appointments ORDER BY date DESC";
                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                $status = $row['status'] ?? 'Pending';

                                $badge_color = '#f0ad4e'; // Pending
                                if ($status == 'Confirmed')
                                    $badge_color = '#0275d8';
                                if ($status == 'Completed')
                                    $badge_color = '#27ae60';
                                if ($status == 'Cancelled')
                                    $badge_color = '#d9534f';
                                ?>
                                <tr>
                                    <td style="color: #666;"><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                    <td>
                                        <strong style="display:block;"><?php echo htmlspecialchars($row['name']); ?></strong>
                                        <span
                                            style="font-size: 11px; color: #888;"><?php echo htmlspecialchars($row['phone']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['service']); ?></td>
                                    <td>
                                        <strong style="color: #d63384; font-size: 12px;">
                                            <?php echo htmlspecialchars($row['branch'] ?? 'Not Specified'); ?>
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="status-badge" style="background-color: <?php echo $badge_color; ?>;">
                                            <?php echo strtoupper($status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <?php if ($status == 'Pending'): ?>
                                                <a href="appointments.php?id=<?php echo $row['id']; ?>&action=confirm"
                                                    class="btn-status btn-accept"><i class="fas fa-check"></i> ACCEPT</a>
                                                <a href="appointments.php?id=<?php echo $row['id']; ?>&action=cancel"
                                                    class="btn-reject" title="Reject"><i class="fas fa-times"></i></a>

                                            <?php elseif ($status == 'Confirmed'): ?>
                                                <a href="appointments.php?id=<?php echo $row['id']; ?>&action=complete"
                                                    class="btn-status btn-complete"><i class="fas fa-check-double"></i> COMPLETE</a>

                                            <?php else: ?>
                                                <span style="color: #ccc; font-size: 11px; margin-right: 10px;">Closed</span>
                                            <?php endif; ?>

                                            <a href="appointments.php?delete=<?php echo $row['id']; ?>" class="btn-delete"
                                                onclick="return confirm('Delete booking?');"><i
                                                    class="fas fa-trash-alt"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 40px;">No appointments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>

</html>
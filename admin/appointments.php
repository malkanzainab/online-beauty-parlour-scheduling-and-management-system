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
        // Get appointment details before updating
        $getAppt = $conn->prepare("SELECT name, email, service, branch, date, package FROM appointments WHERE id = ?");
        $getAppt->bind_param("i", $id);
        $getAppt->execute();
        $result = $getAppt->get_result();
        $appt = $result->fetch_assoc();
        
        // Update status
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $id);
        $stmt->execute();
        
        // Send email notification
        if ($appt && $appt['email']) {
            $to = $appt['email'];
            $subject = "Appointment Status Update - Blush & Bloom";
            
            $status_color = '#f0ad4e';
            $status_message = 'Your appointment is being reviewed';
            
            if ($new_status == 'Confirmed') {
                $status_color = '#0275d8';
                $status_message = 'Great news! Your appointment has been confirmed';
            } elseif ($new_status == 'Completed') {
                $status_color = '#27ae60';
                $status_message = 'Thank you for visiting us!';
            } elseif ($new_status == 'Cancelled') {
                $status_color = '#d9534f';
                $status_message = 'Your appointment has been cancelled';
            }
            
            $email_message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #d63384 0%, #e85fa0 100%); color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: #f9f9f9; }
                    .status-badge { background: $status_color; color: white; padding: 10px 20px; border-radius: 5px; display: inline-block; font-weight: bold; }
                    .details { background: white; padding: 15px; margin: 10px 0; }
                    .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>BLUSH & BLOOM</h1>
                        <p>Appointment Status Update</p>
                    </div>
                    <div class='content'>
                        <h2>Hello " . $appt['name'] . ",</h2>
                        <p>$status_message</p>
                        
                        <div class='status-badge'>$new_status</div>
                        
                        <div class='details'>
                            <h3>Appointment Details:</h3>
                            <p><strong>Appointment ID:</strong> #$id</p>
                            <p><strong>Service:</strong> " . $appt['service'] . "</p>
                            " . (!empty($appt['package']) ? "<p><strong>Package:</strong> " . $appt['package'] . "</p>" : "") . "
                            <p><strong>Branch:</strong> " . $appt['branch'] . "</p>
                            <p><strong>Date:</strong> " . date('F j, Y', strtotime($appt['date'])) . "</p>
                        </div>
                        
                        <p>Track your appointment: <a href='http://localhost/online-beauty-parlour-scheduling-and-management-system/track_appointment.php'>Track Here</a></p>
                    </div>
                    <div class='footer'>
                        <p>Blush & Bloom | Rajkot, Gujarat</p>
                        <p>+91 9876543210</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: Blush & Bloom <noreply@blushandbloom.com>" . "\r\n";
            
            @mail($to, $subject, $email_message, $headers);
        }
        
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
                            <th>PACKAGE/OFFER</th>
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
                                        <span style="font-size: 12px; color: #555;">
                                            <?php 
                                                $package = $row['package'] ?? 'None';
                                                if (!empty($package)) {
                                                    echo htmlspecialchars($package);
                                                } else {
                                                    echo '<span style="color: #999;">-</span>';
                                                }
                                            ?>
                                        </span>
                                    </td>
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
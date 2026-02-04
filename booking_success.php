<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<script>window.location.href='appointment.php';</script>";
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM appointments WHERE id = $id";
$result = $conn->query($sql);
$booking = $result->fetch_assoc();

if (!$booking) {
    echo "<h2 style='text-align:center; padding:50px;'>Booking not found.</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Booking Confirmed | Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-wrapper {
            max-width: 800px;
            margin: 60px auto;
            padding: 40px;
            background: #fff;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            border-radius: 8px;
            text-align: center;
        }
        .status-tracker {
            display: flex;
            justify-content: space-between;
            margin: 40px 0;
            position: relative;
        }
        .status-tracker::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #eee;
            z-index: 0;
        }
        .step {
            position: relative;
            z-index: 1;
            background: #fff;
            padding: 0 10px;
            text-align: center;
        }
        .step-circle {
            width: 30px;
            height: 30px;
            background: #eee;
            border-radius: 50%;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #888;
        }
        .step.active .step-circle {
            background: #d63384;
            color: #fff;
            box-shadow: 0 0 0 5px rgba(214, 51, 132, 0.2);
        }
        .step.completed .step-circle {
            background: #27ae60;
            color: #fff;
        }
        .step p { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        
        .receipt-box {
            background: #fdfdfd;
            border: 1px dashed #d63384;
            padding: 30px;
            text-align: left;
            margin-top: 30px;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .receipt-row:last-child { border: none; }
        .status-badge {
            background: #fff3cd;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<div class="success-wrapper">
    <i class="fas fa-check-circle" style="font-size: 60px; color: #27ae60; margin-bottom: 20px;"></i>
    <h1 class="serif-title" style="font-size: 32px;">Booking Request Sent</h1>
    <p style="color: #666;">Thank you, <?php echo htmlspecialchars($booking['name']); ?>. We have received your request.</p>

    <div class="status-tracker">
        <div class="step completed">
            <div class="step-circle"><i class="fas fa-check"></i></div>
            <p>Submitted</p>
        </div>
        <div class="step <?php echo ($booking['status'] == 'Pending') ? 'active' : 'completed'; ?>">
            <div class="step-circle">2</div>
            <p>Pending</p>
        </div>
        <div class="step <?php echo ($booking['status'] == 'Confirmed' || $booking['status'] == 'Completed') ? 'active' : ''; ?>">
            <div class="step-circle">3</div>
            <p>Confirmed</p>
        </div>
    </div>

    <div class="receipt-box">
        <h3 style="margin-bottom: 20px; font-family: 'Playfair Display';">Appointment Details</h3>
        <div class="receipt-row">
            <span><strong>Booking ID:</strong></span>
            <span>#<?php echo $booking['id']; ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Service:</strong></span>
            <span><?php echo htmlspecialchars($booking['service']); ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Date:</strong></span>
            <span><?php echo date('F d, Y', strtotime($booking['date'])); ?></span>
        </div>
        <div class="receipt-row">
            <span><strong>Current Status:</strong></span>
            <span class="status-badge"><?php echo $booking['status']; ?></span>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <a href="index.php" class="btn-text">RETURN TO HOME</a>
        <a href="track_appointment.php" class="btn-text" style="margin-left: 20px;">TRACK STATUS</a>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
<?php
include 'config.php';
include 'header.php';
?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
$search_results = [];
$error = "";

if (isset($_POST['track'])) {
    $search = $conn->real_escape_string($_POST['contact']);
    // Search by email or phone
    $sql = "SELECT * FROM appointments WHERE email = '$search' OR phone = '$search' ORDER BY id DESC";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    } else {
        $error = "No appointments found for this email or phone number.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Track Appointment | Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="track_appointment.css">
</head>
<body>

<section class="track-hero">
    <h1 class="serif-title">Track Your Appointment</h1>
    <p style="color: #666; margin-bottom: 30px;">Enter your Email Address or Phone Number to check your appointment status.</p>

    <div class="track-box">
        <form method="POST">
            <input type="text" name="contact" class="track-input" placeholder="e.g. jane@example.com or 9876543210" required>
            <button type="submit" name="track" class="book-now-btn">CHECK STATUS</button>
        </form>
        <?php if($error): ?>
            <p style="color: #d9534f; margin-top: 15px; font-size: 13px;"><?php echo $error; ?></p>
        <?php endif; ?>
    </div>
</section>

<?php if(!empty($search_results)): ?>
<section class="container" style="padding-bottom: 80px;">
    <?php foreach($search_results as $appt): 
        $status = isset($appt['status']) ? $appt['status'] : 'Pending';
        $progress = ($status == 'Confirmed') ? 2 : 1;
        if($status == 'Completed') $progress = 3;
        if($status == 'Cancelled') $progress = 0;
    ?>
    <div class="status-card">
        <div>
            <h3 style="margin-bottom: 5px; font-family: 'Playfair Display';">Appointment #<?php echo $appt['id']; ?></h3>
            <p style="font-size: 13px; color: #888;">Booked on: <?php echo date('M d, Y', strtotime($appt['created_at'] ?? date('Y-m-d'))); ?></p>
            <p style="font-size: 14px; margin-top: 5px;">Service: <strong><?php echo $appt['service']; ?></strong></p>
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
                <div class="step-dot <?php echo ($progress >= 1) ? 'active' : ''; ?>" title="Pending"></div>
                <div class="step-dot <?php echo ($progress >= 2) ? 'active' : ''; ?>" title="Confirmed"></div>
                <div class="step-dot <?php echo ($progress >= 3) ? 'active' : ''; ?>" title="Completed"></div>
            </div>
            <p style="font-size: 11px; color: #aaa; margin-top: 5px;">
                <?php 
                if($progress == 1) echo "Your appointment is pending confirmation.";
                if($progress == 2) echo "Your appointment is confirmed for " . date('M d, Y', strtotime($appt['date'])) . ".";
                if($progress == 3) echo "Your appointment has been completed.";
                ?>
            </p>
            <?php endif; ?>

            <a href="booking_success.php?id=<?php echo $appt['id']; ?>" class="view-details-link">View Details</a>
        </div>
    </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
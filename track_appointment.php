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
    
    <script>
    // Auto-refresh appointment status every 10 seconds
    let refreshInterval;
    let lastCheck = Date.now();
    
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        const bgColor = type === 'success' ? '#27ae60' : '#d63384';
        notification.style.cssText = `position: fixed; top: 100px; right: 20px; background: ${bgColor}; color: white; padding: 15px 25px; border-radius: 5px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9999; font-size: 14px; font-weight: 600;`;
        notification.innerHTML = '<i class="fas fa-bell"></i> ' + message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    function refreshStatus() {
        <?php if(!empty($search_results)): ?>
        // Show checking notification
        const now = Date.now();
        const timeSince = Math.floor((now - lastCheck) / 1000);
        
        // Reload the page to get fresh data
        const currentUrl = window.location.href;
        
        fetch(currentUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'contact=<?php echo isset($_POST['contact']) ? urlencode($_POST['contact']) : ''; ?>&track=1'
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newCards = doc.querySelectorAll('.status-card');
            const currentCards = document.querySelectorAll('.status-card');
            
            let hasChanges = false;
            
            newCards.forEach((newCard, index) => {
                if (currentCards[index]) {
                    const newStatus = newCard.querySelector('span[style*="text-transform"]');
                    const oldStatus = currentCards[index].querySelector('span[style*="text-transform"]');
                    
                    if (newStatus && oldStatus && newStatus.textContent.trim() !== oldStatus.textContent.trim()) {
                        currentCards[index].innerHTML = newCard.innerHTML;
                        hasChanges = true;
                    }
                }
            });
            
            if (hasChanges) {
                showNotification('Appointment status has been updated!', 'success');
                // Play a sound if available
                try {
                    const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBCyGzvLZiTUIGGS87OihUBELTKXh8bVkHAdYptvy05MnCSlnvOLrpVMRE01m3/DMey0GH3q84eOXRgsXXrPj67BVFApMoeDyvmwhBzmO1fPPgC4HJHnD79+SQgoYYrLs6qxWGAxLpuPxuGUZB1qo6fLUkjUJKWm95OqnVBETTWfg8c5+MgYgernx4ptNDhVbtOnwsmAZBE+j3fG7ciQFKn7F7dCQPwsWZLvk6qpZFgtPpuTw/w==');
                    audio.play();
                } catch(e) {}
            }
            
            lastCheck = now;
        })
        .catch(error => {
            console.log('Auto-refresh error:', error);
        });
        <?php endif; ?>
    }
    
    // Show initial notification that auto-refresh is active
    <?php if(!empty($search_results)): ?>
    showNotification('Real-time tracking active! Updates every 10 seconds.', 'info');
    
    // Start auto-refresh
    refreshInterval = setInterval(refreshStatus, 10000); // Refresh every 10 seconds
    
    // Add visual indicator
    const indicator = document.createElement('div');
    indicator.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background: rgba(214, 51, 132, 0.95); color: white; padding: 10px 20px; border-radius: 25px; font-size: 13px; z-index: 1000; box-shadow: 0 2px 10px rgba(0,0,0,0.2); font-weight: 600;';
    indicator.innerHTML = '<i class="fas fa-sync-alt" style="margin-right: 8px; animation: spin 2s linear infinite;"></i> Auto-updating...';
    document.body.appendChild(indicator);
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin { 
            0% { transform: rotate(0deg); } 
            100% { transform: rotate(360deg); } 
        }
    `;
    document.head.appendChild(style);
    
    // Test notification on page load
    setTimeout(() => {
        showNotification('Checking for status updates...', 'info');
    }, 5000);
    <?php endif; ?>
    </script>
</section>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
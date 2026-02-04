<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order or Appointment - Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TRACK HERO BANNER -->
<section class="offers-hero-banner" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('images/track.avif') center/cover no-repeat;">
    <div class="offers-hero-overlay">
        <div class="offers-hero-content">
            <h1 class="serif-title white-text">Track Your Order or Appointment</h1>
            <p class="offers-hero-subtext">Stay updated with your bookings and purchases</p>
        </div>
    </div>
</section>

<!-- TRACKING OPTIONS SECTION -->
<section class="special-offers-section">
    <div class="section-header">
        <p class="subtitle">TRACK YOUR BOOKINGS</p>
        <h2 class="serif-title">What would you like to track?</h2>
        <p class="section-subtitle">Choose an option below to check your status</p>
    </div>

    <div class="tracking-cards-grid">
        <!-- Track Order Card -->
        <a href="track_order.php" class="tracking-option-card">
            <div class="tracking-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h3>Track Order</h3>
            <p>Check the status of your product orders and delivery information</p>
            <div class="tracking-features">
                <ul>
                    <li><i class="fas fa-check-circle"></i> Order Status</li>
                    <li><i class="fas fa-check-circle"></i> Delivery Updates</li>
                    <li><i class="fas fa-check-circle"></i> Order History</li>
                </ul>
            </div>
            <button class="offer-btn">Track My Order</button>
        </a>

        <!-- Track Appointment Card -->
        <a href="track_appointment.php" class="tracking-option-card">
            <div class="tracking-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <h3>Track Appointment</h3>
            <p>View your appointment details, status, and upcoming bookings</p>
            <div class="tracking-features">
                <ul>
                    <li><i class="fas fa-check-circle"></i> Appointment Status</li>
                    <li><i class="fas fa-check-circle"></i> Booking Details</li>
                    <li><i class="fas fa-check-circle"></i> Upcoming Visits</li>
                </ul>
            </div>
            <button class="offer-btn">Track My Appointment</button>
        </a>
    </div>
</section>

<!-- HELP SECTION -->
<section class="offer-banner offer-banner-modern">
    <div class="offer-content">
        <div class="contact-icon">
            <i class="fas fa-headset"></i>
        </div>
        <h2>Need Help?</h2>
        <p>Contact us for any assistance</p>
        <a href="locate.php" class="btn-appointment">CONTACT US</a>
    </div>
</section>

<?php include("footer.php"); ?>
</body>
</html>

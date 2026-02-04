<?php include 'config.php'; ?>
<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="service-hero">
    <video autoplay muted loop class="service-hero-video">
        <source src="videos/services.mp4" type="video/mp4">
    </video>
    <div class="service-hero-overlay"></div>
    <div class="container">
        <p class="subtitle">INDULGE YOURSELF</p>
        <h1 class="serif-title">Our Premium Services</h1>
    </div>
</section>

<section class="services-grid-section">
    <div class="container">
        <div class="service-category-grid">
            
            <div class="service-card">
                <div class="service-img">
                    <img src="images/hairstyling.jpg" alt="Luxury Hair Styling">
                </div>
                <div class="service-info">
                    <h3>Hair Styling & Color</h3>
                    <p>From precision cuts to vibrant global coloring, our stylists tailor a look specifically for your features.</p>
                    <a href="appointment.php" class="btn-text">BOOK APPOINTMENT</a>
                </div>
            </div>

            <div class="service-card">
                <div class="service-img">
                    <img src="images/cosmetology.jpg" alt="Advanced Cosmetology">
                </div>
                <div class="service-info">
                    <h3>Cosmetology</h3>
                    <p>Advanced skincare treatments designed to give you a radiant, healthy glow using top-tier products.</p>
                    <a href="appointment.php" class="btn-text">BOOK APPOINTMENT</a>
                </div>
            </div>

            <div class="service-card">
                <div class="service-img">
                    <img src="images/nail-artistry.jpg" alt="Nail Artistry">
                </div>
                <div class="service-info">
                    <h3>Nail Artistry</h3>
                    <p>Our expert technicians create precision masterpieces, from classic manicures to modern chrome art.</p>
                    <a href="appointment.php" class="btn-text">BOOK APPOINTMENT</a>
                </div>
            </div>

        </div>
    </div>
</section>
<?php include("footer.php"); ?>
 </body>
</html>
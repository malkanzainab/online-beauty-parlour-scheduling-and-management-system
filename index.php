<?php include("header.php"); ?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<section class="main-slider">
    <div class="slider-wrapper">
        <div class="hero-slide active">
            <div class="hero-image" style="background-image: url('images/hair.jpg');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="subtitle">Experience the Art of Hair</p>
                <h1>BLUSH & BLOOM</h1>
                <a href="services.php" class="hero-btn">EXPLORE SERVICES</a>
            </div>
        </div>

        <div class="hero-slide">
            <div class="hero-image" style="background-image: url('images/skincare.jpg');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="subtitle">Luxury Skincare</p>
                <h1>RENEW YOUR GLOW</h1>
                <a href="appointment.php" class="hero-btn">BOOK A FACIAL</a>
            </div>
        </div>

        <div class="hero-slide">
            <div class="hero-image" style="background-image: url('images/nailart.avif');"></div>
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <p class="subtitle">Premium Nail Art</p>
                <h1>DIAMOND FINISH</h1>
                <a href="services.php" class="hero-btn">VIEW DESIGNS</a>
            </div>
        </div>
    </div>

    <div class="slider-dots">
        <span class="dot active" onclick="currentSlide(0)"></span>
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
    </div>
</section>

<section class="indulge-section">
    <div class="indulge-container">
        <div class="indulge-text reveal-left">
            <h2 class="serif-title">Indulge in the <br>Extraordinary</h2>
            <p class="indulge-description">
                Blush & Bloom is Rajkot’s premier salon destination. With a focus on modern 
                trends and classic elegance, we cater to the beauty needs of trendsetters 
                and celebrities alike. For nearly a decade, we have been a benchmark in 
                luxury hair, beauty, and nail care.
            </p>
            <a href="about.php" class="outline-btn">DISCOVER MORE</a>
        </div>

        <div class="indulge-image-wrapper reveal-right">
    <div class="indulge-image">
        <img src="images/model.jpg" alt="Blush and Bloom Luxury Salon">
    </div>
    <div class="image-accent"></div>
</div>
            <div class="image-accent"></div>
        </div>
    </div>
</section>

<section class="palace-section">
    <div class="palace-container">
        <div class="palace-header">
            <p class="subtitle">INDULGE YOURSELF</p>
            <h2 class="serif-title">Your Palace of Beauty</h2>
        </div>

        <div class="palace-grid">
            <div class="palace-item reveal-up">
                <div class="palace-icon">
                    <img src="images/hair-icon.png" alt="Hair">
                </div>
                <h3>Hair</h3>
                <p>Hair stylists at Blush & Bloom believe that beauty is different for every person, which is why we do not mass produce but tailor-make a look.</p>
            </div>

            <div class="palace-item reveal-up" style="transition-delay: 0.2s;">
                <div class="palace-icon">
                    <img src="images/cosmetology-icon.png" alt="Cosmetology">
                </div>
                <h3>Cosmetology</h3>
                <p>Your path to radiant skin starts here with top-notch, advanced cosmetology services especially customised for you.</p>
            </div>

            <div class="palace-item reveal-up" style="transition-delay: 0.4s;">
                <div class="palace-icon">
                    <img src="images/makeup-icon.png" alt="Make-Up">
                </div>
                <h3>Make-Up</h3>
                <p>Step into the spotlight with makeup services at Blush & Bloom that highlights your unique style and natural features.</p>
            </div>

            <div class="palace-item reveal-up" style="transition-delay: 0.6s;">
                <div class="palace-icon">
                    <img src="images/nailpolish-icon.png" alt="Nails">
                </div>
                <h3>Nails</h3>
                <p>Nail Goals? We’ve got you covered! Our expert team is all about precision & creating masterpieces with every stroke.</p>
            </div>
        </div>
    </div>
</section>


<section class="offer-banner">
    <div class="offer-content">
        <h2>Flat 30% off on <br>your first visit</h2>
        <p>*t&c apply</p>
        <a href="appointment.php" class="btn-appointment">BOOK AN APPOINTMENT</a>
    </div>
</section>


<section class="testimonials-section">
    <div class="testimonials-header">
        <p class="testimonials-subtitle">TESTIMONIALS</p>
        <h2 class="serif-title">Comments & Reviews</h2>
    </div>

    <div class="testimonials-slider">
        <div class="testimonials-container">
            <div class="testimonial-card active">
                <div class="stars">★★★★★</div>
                <p class="review-text">I had a fantastic experience at Blush & Bloom Salon! The staff is truly amazing, providing exceptional service in a caring and professional environment.</p>
                <h4 class="client-name">Aanchal Wadhwani</h4>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="review-text">I was staying at a hotel nearby and only spoke English so I was delighted that it was easy to communicate with all the staff. Highly recommended!</p>
                <h4 class="client-name">Sarah Derecourt</h4>
            </div>

            <div class="testimonial-card">
                <div class="stars">★★★★★</div>
                <p class="review-text">I had a wonderful time at Juice Salon! The staff is genuinely great, offering superb services in a warm and welcoming setting.</p>
                <h4 class="client-name">Astha Mahajan</h4>
            </div>
        </div>
        
        <div class="testimonial-dots">
            <span class="dot active" onclick="currentReview(0)"></span>
            <span class="dot" onclick="currentReview(1)"></span>
            <span class="dot" onclick="currentReview(2)"></span>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>
<script src="slider.js"></script>
<script src="script.js"></script>

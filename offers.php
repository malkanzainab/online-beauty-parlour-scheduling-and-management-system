<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusive Offers - Blush & Bloom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- OFFERS HERO BANNER -->
<section class="offers-hero-banner">
    <div class="offers-hero-overlay">
        <div class="offers-hero-content">
            <h1 class="serif-title white-text">Exclusive Offers & Promotions</h1>
            <p class="offers-hero-subtext">Discover our amazing deals and special offers</p>
        </div>
    </div>
</section>

<!-- SPECIAL OFFERS SECTION -->
<section class="special-offers-section">
    <div class="section-header">
        <h2 class="serif-title">Limited Time Offers</h2>
        <p class="section-subtitle">Don't miss out on our exclusive deals!</p>
    </div>

    <div class="offers-grid">
        <a href="appointment.php?service=Hair%20Treatment%20Package&offer=Hair%20Treatment%20Package" class="offer-card offer-card-1">
            <div class="offer-badge">SAVE 30%</div>
            <div class="offer-icon"><i class="fas fa-cut"></i></div>
            <h3>Hair Treatment Package</h3>
            <p class="original-price"><strike>₹5,000</strike></p>
            <p class="offer-price">₹3,500</p>
            <p class="offer-details">Includes: Hair Spa, Massage & Styling</p>
            <button class="offer-btn">Book Now</button>
        </a>

        <a href="appointment.php?service=Bridal%20Makeup&offer=Bridal%20Makeup" class="offer-card offer-card-2">
            <div class="offer-badge">SAVE 25%</div>
            <div class="offer-icon"><i class="fas fa-heart"></i></div>
            <h3>Bridal Makeup</h3>
            <p class="original-price"><strike>₹8,000</strike></p>
            <p class="offer-price">₹6,000</p>
            <p class="offer-details">Complete bridal package with trial</p>
            <button class="offer-btn">Book Now</button>
        </a>

        <a href="appointment.php?service=Facial%20%26%20Skin%20Care&offer=Facial%20%26%20Skin%20Care" class="offer-card offer-card-3">
            <div class="offer-badge">SAVE 40%</div>
            <div class="offer-icon"><i class="fas fa-spa"></i></div>
            <h3>Facial & Skin Care</h3>
            <p class="original-price"><strike>₹4,000</strike></p>
            <p class="offer-price">₹2,400</p>
            <p class="offer-details">Premium facials with premium products</p>
            <button class="offer-btn">Book Now</button>
        </a>

        <a href="appointment.php?service=Party%20Makeup&offer=Party%20Makeup" class="offer-card offer-card-4">
            <div class="offer-badge">SAVE 35%</div>
            <div class="offer-icon"><i class="fas fa-magic"></i></div>
            <h3>Party Makeup</h3>
            <p class="original-price"><strike>₹3,500</strike></p>
            <p class="offer-price">₹2,275</p>
            <p class="offer-details">Glam & trendy makeup looks</p>
            <button class="offer-btn">Book Now</button>
        </a>

        <a href="appointment.php?service=Spa%20Combo&offer=Spa%20Combo" class="offer-card offer-card-5">
            <div class="offer-badge">SAVE 20%</div>
            <div class="offer-icon"><i class="fas fa-hand-sparkles"></i></div>
            <h3>Spa Combo</h3>
            <p class="original-price"><strike>₹6,500</strike></p>
            <p class="offer-price">₹5,200</p>
            <p class="offer-details">Body massage + Face massage combo</p>
            <button class="offer-btn">Book Now</button>
        </a>

        <a href="appointment.php?service=Hair%20Coloring&offer=Hair%20Coloring" class="offer-card offer-card-6">
            <div class="offer-badge">SAVE 33%</div>
            <div class="offer-icon"><i class="fas fa-brush"></i></div>
            <h3>Hair Coloring</h3>
            <p class="original-price"><strike>₹6,000</strike></p>
            <p class="offer-price">₹4,000</p>
            <p class="offer-details">Premium hair color with treatment</p>
            <button class="offer-btn">Book Now</button>
        </a>
    </div>
</section>

<!-- LOYALTY OFFERS SECTION -->
<section class="loyalty-offers-section">
    <div class="section-header">
        <h2 class="serif-title">Loyalty Rewards</h2>
        <p class="section-subtitle">More visits, more benefits!</p>
    </div>

    <div class="loyalty-grid">
        <a href="appointment.php?service=Loyalty%20Reward%20-%20First%20Visit&offer=Loyalty%20Reward%20-%20First%20Visit" class="loyalty-card">
            <div class="loyalty-icon"><i class="fas fa-gift"></i></div>
            <h3>First Visit</h3>
            <p>Get <span class="highlight-text">₹500</span> off on any service</p>
        </a>

        <a href="appointment.php?service=Loyalty%20Reward%20-%205%20Visits&offer=Loyalty%20Reward%20-%205%20Visits" class="loyalty-card">
            <div class="loyalty-icon"><i class="fas fa-star"></i></div>
            <h3>5 Visits</h3>
            <p>Earn <span class="highlight-text">₹2,000</span> in rewards</p>
        </a>

        <a href="appointment.php?service=Loyalty%20Reward%20-%20VIP%20Member&offer=Loyalty%20Reward%20-%20VIP%20Member" class="loyalty-card">
            <div class="loyalty-icon"><i class="fas fa-crown"></i></div>
            <h3>VIP Member</h3>
            <p>Get <span class="highlight-text">20% off</span> on all services</p>
        </a>

        <a href="appointment.php?service=Loyalty%20Reward%20-%20Birthday%20Special&offer=Loyalty%20Reward%20-%20Birthday%20Special" class="loyalty-card">
            <div class="loyalty-icon"><i class="fas fa-birthday-cake"></i></div>
            <h3>Birthday Special</h3>
            <p>Extra <span class="highlight-text">15% off</span> on your birthday</p>
        </a>
    </div>
</section>

<section class="signature-packages">
    <div class="section-header">
        <h2 class="serif-title">Signature Packages</h2>
        <p class="section-subtitle">Choose the perfect package for you</p>
    </div>

    <div class="packages-grid">
        <a href="appointment.php?package=Basic" class="package-card">
            <div class="package-icon"><i class="fas fa-gem"></i></div>
            <h3>Basic</h3>
            <p class="pay-label">Pay</p>
            <div class="price">₹11,000</div>
            <div class="package-details">
                <p><strong>Get service worth</strong><br>₹13,750</p>
                <div class="benefit-section">
                    <p class="benefit-label">Benefit:</p>
                    <p class="highlight">25% Off (6 months)<br>Extra Value: ₹2,750</p>
                </div>
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> Hair Services</li>
                    <li><i class="fas fa-check"></i> Basic Facials</li>
                    <li><i class="fas fa-check"></i> Massage</li>
                </ul>
            </div>
            <button class="package-btn">Choose Plan</button>
        </a>

        <a href="appointment.php?package=Prime" class="package-card">
            <div class="package-icon"><i class="fas fa-certificate"></i></div>
            <h3>Prime</h3>
            <p class="pay-label">Pay</p>
            <div class="price">₹21,000</div>
            <div class="package-details">
                <p><strong>Get service worth</strong><br>₹27,300</p>
                <div class="benefit-section">
                    <p class="benefit-label">Benefit:</p>
                    <p class="highlight">30% Off (10 months)<br>Extra Value: ₹6,300</p>
                </div>
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> Advanced Hair Care</li>
                    <li><i class="fas fa-check"></i> Premium Facials</li>
                    <li><i class="fas fa-check"></i> Full Body Massage</li>
                    <li><i class="fas fa-check"></i> Styling Services</li>
                </ul>
            </div>
            <button class="package-btn">Choose Plan</button>
        </a>

        <a href="appointment.php?package=Silver" class="package-card package-card-featured">
            <div class="package-badge">POPULAR</div>
            <div class="package-icon"><i class="fas fa-medal"></i></div>
            <h3>Silver</h3>
            <p class="pay-label">Pay</p>
            <div class="price">₹42,000</div>
            <div class="package-details">
                <p><strong>Get service worth</strong><br>₹56,700</p>
                <div class="benefit-section">
                    <p class="benefit-label">Benefit:</p>
                    <p class="highlight">35% Off (12 months)<br>Extra Value: ₹14,700</p>
                </div>
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> All Prime Services</li>
                    <li><i class="fas fa-check"></i> Spa Treatments</li>
                    <li><i class="fas fa-check"></i> Bridal Makeup</li>
                    <li><i class="fas fa-check"></i> Priority Booking</li>
                </ul>
            </div>
            <button class="package-btn package-btn-featured">Choose Plan</button>
        </a>

        <a href="appointment.php?package=Gold" class="package-card">
            <div class="package-icon"><i class="fas fa-trophy"></i></div>
            <h3>Gold</h3>
            <p class="pay-label">Pay</p>
            <div class="price">₹75,000</div>
            <div class="package-details">
                <p><strong>Get service worth</strong><br>₹1,05,000</p>
                <div class="benefit-section">
                    <p class="benefit-label">Benefit:</p>
                    <p class="highlight">40% Off (18 months)<br>Extra Value: ₹30,000</p>
                </div>
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> All Silver Services</li>
                    <li><i class="fas fa-check"></i> Luxury Treatments</li>
                    <li><i class="fas fa-check"></i> Personal Consultant</li>
                    <li><i class="fas fa-check"></i> VIP Access</li>
                </ul>
            </div>
            <button class="package-btn">Choose Plan</button>
        </a>

        <a href="appointment.php?package=Platinum" class="package-card">
            <div class="package-icon"><i class="fas fa-crown"></i></div>
            <h3>Platinum</h3>
            <p class="pay-label">Pay</p>
            <div class="price">₹1,00,000</div>
            <div class="package-details">
                <p><strong>Get service worth</strong><br>₹1,45,000</p>
                <div class="benefit-section">
                    <p class="benefit-label">Benefit:</p>
                    <p class="highlight">45% Off (18 months)<br>Extra Value: ₹45,000</p>
                </div>
                <ul class="features-list">
                    <li><i class="fas fa-check"></i> All Gold Services</li>
                    <li><i class="fas fa-check"></i> Exclusive Treatments</li>
                    <li><i class="fas fa-check"></i> Home Service</li>
                    <li><i class="fas fa-check"></i> Lifetime Benefits</li>
                </ul>
            </div>
            <button class="package-btn">Choose Plan</button>
        </a>
    </div>
</section>

<?php include("footer.php"); ?>
 </body>
</html>
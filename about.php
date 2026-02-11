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

<section class="about-hero">
    <div class="container fade-in">
        <div class="about-grid">
            <div class="about-content">
                <p class="subtitle" style="color: #d63384; font-weight: 600; letter-spacing: 3px; font-size: 12px; margin-bottom: 15px;">ABOUT US</p>
                <h1 class="serif-title" style="font-size: 52px; line-height: 1.2; margin-bottom: 25px;">Indulge in the <span style="color: #d63384;">Extraordinary</span></h1>
                <p class="brand-text" style="font-size: 16px; line-height: 1.8; color: #555; margin-bottom: 20px;">
                    Blush & Bloom is Rajkot's premier salon destination. With a focus on modern trends and classic elegance, we cater to the beauty needs of trendsetters and celebrities alike.
                </p>
                <p class="brand-text" style="font-size: 16px; line-height: 1.8; color: #555; margin-bottom: 30px;">
                    For nearly a decade, we have been a benchmark in luxury hair, beauty, and nail care.
                </p>
                
                <div class="stats-row" style="display: flex; gap: 40px; margin: 35px 0;">
                    <div class="stat-item" style="text-align: center;">
                        <strong style="display: block; font-size: 48px; color: #d63384; font-family: 'Playfair Display', serif;">10+</strong>
                        <span style="font-size: 14px; color: #888; letter-spacing: 2px; text-transform: uppercase;">Years Experience</span>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <strong style="display: block; font-size: 48px; color: #d63384; font-family: 'Playfair Display', serif;">50k+</strong>
                        <span style="font-size: 14px; color: #888; letter-spacing: 2px; text-transform: uppercase;">Happy Clients</span>
                    </div>
                    <div class="stat-item" style="text-align: center;">
                        <strong style="display: block; font-size: 48px; color: #d63384; font-family: 'Playfair Display', serif;">6</strong>
                        <span style="font-size: 14px; color: #888; letter-spacing: 2px; text-transform: uppercase;">Branches</span>
                    </div>
                </div>
                
                <a href="appointment.php" class="outline-btn" style="display: inline-block; border: 2px solid #d63384; color: #d63384; padding: 12px 30px; text-decoration: none; letter-spacing: 2px; font-size: 13px; font-weight: 600; transition: 0.3s; margin-top: 20px;">BOOK APPOINTMENT</a>
            </div>
            <div class="about-image">
                <img src="images/about.jpg" alt="Luxury Makeup" class="reveal-img" style="border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section style="padding: 80px 20px; background: #fafafa;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <p class="subtitle" style="color: #d63384; font-weight: 600; letter-spacing: 3px; font-size: 12px; margin-bottom: 15px;">WHY CHOOSE US</p>
            <h2 class="serif-title" style="font-size: 42px;">Our Values & Promise</h2>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px;">
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center; transition: transform 0.3s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #d63384, #ff6ec4); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-award" style="font-size: 36px; color: white;"></i>
                </div>
                <h3 style="font-size: 22px; margin-bottom: 15px; color: #333;">Excellence</h3>
                <p style="color: #666; line-height: 1.8;">We maintain the highest standards in every service, ensuring you leave feeling your absolute best.</p>
            </div>
            
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center; transition: transform 0.3s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #d63384, #ff6ec4); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-heart" style="font-size: 36px; color: white;"></i>
                </div>
                <h3 style="font-size: 22px; margin-bottom: 15px; color: #333;">Passion</h3>
                <p style="color: #666; line-height: 1.8;">Our team loves what they do, bringing creativity and dedication to every appointment.</p>
            </div>
            
            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center; transition: transform 0.3s;">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #d63384, #ff6ec4); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px;">
                    <i class="fas fa-leaf" style="font-size: 36px; color: white;"></i>
                </div>
                <h3 style="font-size: 22px; margin-bottom: 15px; color: #333;">Sustainability</h3>
                <p style="color: #666; line-height: 1.8;">We use eco-friendly, cruelty-free products that are gentle on you and the planet.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section style="padding: 80px 20px; background: white;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div>
                <img src="images/salon.jpg" alt="Blush & Bloom Salon" style="width: 100%; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.15);">
            </div>
            <div>
                <p class="subtitle" style="color: #d63384; font-weight: 600; letter-spacing: 3px; font-size: 12px; margin-bottom: 15px;">OUR STORY</p>
                <h2 class="serif-title" style="font-size: 42px; margin-bottom: 25px;">A Journey of Beauty & Elegance</h2>
                <p style="color: #555; line-height: 1.8; margin-bottom: 20px;">
                    Founded in 2014, Blush & Bloom started with a simple vision: to create a sanctuary where beauty meets artistry. What began as a single salon in Rajkot has now grown into a network of 6 premium locations across the city.
                </p>
                <p style="color: #555; line-height: 1.8; margin-bottom: 20px;">
                    Our founder's passion for transforming beauty rituals into unforgettable experiences drives everything we do. Each stylist, beautician, and nail artist on our team is handpicked for their expertise and commitment to excellence.
                </p>
                <p style="color: #555; line-height: 1.8; margin-bottom: 30px;">
                    Today, we proudly serve over 50,000 satisfied clients, offering cutting-edge treatments, premium products, and personalized care that sets us apart.
                </p>
                <a href="services.php" class="outline-btn" style="display: inline-block; border: 2px solid #d63384; color: #d63384; padding: 12px 30px; text-decoration: none; letter-spacing: 2px; font-size: 13px; font-weight: 600; transition: 0.3s;">EXPLORE SERVICES</a>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section style="padding: 80px 20px; background: #fafafa;">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <p class="subtitle" style="color: #d63384; font-weight: 600; letter-spacing: 3px; font-size: 12px; margin-bottom: 15px;">MEET OUR EXPERTS</p>
            <h2 class="serif-title" style="font-size: 42px;">The Artists Behind Your Beauty</h2>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px;">
            <div style="text-align: center;">
                <div style="width: 200px; height: 200px; margin: 0 auto 20px; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 30px rgba(214, 51, 132, 0.2);">
                    <img src="images/hairstyling.jpg" alt="Head Stylist" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h3 style="font-size: 20px; margin-bottom: 8px; color: #333;">Priya Sharma</h3>
                <p style="color: #d63384; font-weight: 600; font-size: 14px; letter-spacing: 1px;">HEAD STYLIST</p>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">15+ years of experience</p>
            </div>
            
            <div style="text-align: center;">
                <div style="width: 200px; height: 200px; margin: 0 auto 20px; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 30px rgba(214, 51, 132, 0.2);">
                    <img src="images/makeup.jpg" alt="Makeup Artist" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h3 style="font-size: 20px; margin-bottom: 8px; color: #333;">Neha Patel</h3>
                <p style="color: #d63384; font-weight: 600; font-size: 14px; letter-spacing: 1px;">LEAD MAKEUP ARTIST</p>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">Celebrity makeup specialist</p>
            </div>
            
            <div style="text-align: center;">
                <div style="width: 200px; height: 200px; margin: 0 auto 20px; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 30px rgba(214, 51, 132, 0.2);">
                    <img src="images/nailart.jpg" alt="Nail Artist" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h3 style="font-size: 20px; margin-bottom: 8px; color: #333;">Riya Desai</h3>
                <p style="color: #d63384; font-weight: 600; font-size: 14px; letter-spacing: 1px;">MASTER NAIL ARTIST</p>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">Award-winning nail designer</p>
            </div>
            
            <div style="text-align: center;">
                <div style="width: 200px; height: 200px; margin: 0 auto 20px; border-radius: 50%; overflow: hidden; box-shadow: 0 10px 30px rgba(214, 51, 132, 0.2);">
                    <img src="images/skincare.jpg" alt="Skincare Specialist" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h3 style="font-size: 20px; margin-bottom: 8px; color: #333;">Dr. Anjali Shah</h3>
                <p style="color: #d63384; font-weight: 600; font-size: 14px; letter-spacing: 1px;">SKINCARE SPECIALIST</p>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">Certified dermatologist</p>
            </div>
        </div>
    </div>
</section>

<?php include("footer.php"); ?>
<script src="slider.js"></script>
</body>
</html>
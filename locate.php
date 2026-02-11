<?php include("header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locate Us - Blush & Bloom Branches</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .locate-branches-section {
            max-width: 1300px;
            margin: 60px auto;
            padding: 0 30px;
        }

        .branches-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .branches-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            letter-spacing: 2px;
            margin-bottom: 15px;
            font-weight: 400;
        }

        .branches-header p {
            font-size: 14px;
            color: #666;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .branches-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 60px;
        }

        .branch-card {
            background: #ffffff;
            border: 1px solid #e8e8e8;
            padding: 35px;
            text-align: center;
            transition: 0.3s ease;
        }

        .branch-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-color: #d63384;
        }

        .branch-name {
            font-size: 18px;
            font-weight: 600;
            color: #111;
            margin-bottom: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .branch-area {
            font-size: 13px;
            color: #d63384;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        .branch-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
        }

        .branch-detail {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        .branch-detail strong {
            color: #111;
            display: block;
            margin-bottom: 3px;
        }

        .branch-icon {
            font-size: 20px;
            color: #d63384;
            margin-bottom: 8px;
        }

        .branch-btn {
            display: inline-block;
            background: #111;
            color: #fff;
            padding: 10px 25px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: 0.3s ease;
        }

        .branch-btn:hover {
            background: #d63384;
        }

        .branches-map {
            margin-top: 80px;
            padding-top: 60px;
            border-top: 2px solid #e8e8e8;
        }

        .map-title {
            text-align: center;
            font-size: 28px;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .map-subtitle {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-bottom: 30px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .map-container {
            width: 100%;
            height: 550px;
            border: 1px solid #e8e8e8;
            border-radius: 2px;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .branches-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .branches-header h2 {
                font-size: 32px;
            }

            .map-container {
                height: 400px;
            }
        }
    </style>
</head>
<body>

<section class="locate-hero">
    <video autoplay muted loop playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">
        <source src="videos/location.mp4" type="video/mp4">
        <source src="videos/location.webm" type="video/webm">
        Your browser does not support the video tag.
    </video>
    <div class="hero-overlay" style="background: rgba(0, 0, 0, 0.4); z-index: 1;">
        <h1 class="serif-title white-text" style="position: relative; z-index: 2;">Our Branches</h1>
    </div>
</section>

<section class="locate-branches-section">
    <div class="branches-header">
        <h2>Blush & Bloom Branches</h2>
        <p>Visit Us Across Rajkot</p>
    </div>

    <div class="branches-grid">
        <!-- Branch 1: Downtown Rajkot -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Downtown Branch</div>
            <div class="branch-area">University Road</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    101, Luxury Plaza, Near University Road, Rajkot, Gujarat 360005
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 98765 43210
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Downtown%20Branch" class="branch-btn">Book Now</a>
        </div>

        <!-- Branch 2: Akshar Marg -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Akshar Marg Branch</div>
            <div class="branch-area">City Center</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    Plot 45, Akshar Marg, Rajkot, Gujarat 360001
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 97654 32109
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Akshar%20Marg%20Branch" class="branch-btn">Book Now</a>
        </div>

        <!-- Branch 3: Navarangpura -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Navarangpura Branch</div>
            <div class="branch-area">North Rajkot</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    Suite 12, Navarangpura Square, Rajkot, Gujarat 360007
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 96543 21098
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Navarangpura%20Branch" class="branch-btn">Book Now</a>
        </div>

        <!-- Branch 4: Karanpara -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Karanpara Branch</div>
            <div class="branch-area">West Rajkot</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    201, Fashion Hub, Karanpara, Rajkot, Gujarat 360002
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 95432 10987
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Karanpara%20Branch" class="branch-btn">Book Now</a>
        </div>

        <!-- Branch 5: Dhobi Talao -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Dhobi Talao Branch</div>
            <div class="branch-area">South Rajkot</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    503, Prime Tower, Dhobi Talao, Rajkot, Gujarat 360003
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 94321 09876
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Dhobi%20Talao%20Branch" class="branch-btn">Book Now</a>
        </div>

        <!-- Branch 6: Kutch Road -->
        <div class="branch-card">
            <div class="branch-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="branch-name">Kutch Road Branch</div>
            <div class="branch-area">East Rajkot</div>
            
            <div class="branch-info">
                <div class="branch-detail">
                    <strong><i class="fas fa-location-dot" style="color: #d63384; margin-right: 5px;"></i>Address</strong>
                    102, Shree Complex, Kutch Road, Rajkot, Gujarat 360004
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-phone" style="color: #d63384; margin-right: 5px;"></i>Phone</strong>
                    +91 93210 98765
                </div>
                <div class="branch-detail">
                    <strong><i class="fas fa-clock" style="color: #d63384; margin-right: 5px;"></i>Hours</strong>
                    Mon - Sun: 10:00 AM - 8:00 PM
                </div>
            </div>
            
            <a href="appointment.php?branch=Kutch%20Road%20Branch" class="branch-btn">Book Now</a>
        </div>
    </div>

    <div class="branches-map">
        <h3 class="map-title">Find Us On Map</h3>
        <p class="map-subtitle">All Branches - Rajkot, Gujarat</p>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
        <div class="map-container" id="branchesMap"></div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        const branches = [
            {
                name: "Downtown Branch",
                area: "University Road",
                lat: 22.3039,
                lng: 70.8022,
                address: "101, Luxury Plaza, Near University Road, Rajkot",
                phone: "+91 98765 43210"
            },
            {
                name: "Akshar Marg Branch",
                area: "City Center",
                lat: 22.3045,
                lng: 70.7980,
                address: "Plot 45, Akshar Marg, Rajkot",
                phone: "+91 97654 32109"
            },
            {
                name: "Navarangpura Branch",
                area: "North Rajkot",
                lat: 22.3150,
                lng: 70.7895,
                address: "Suite 12, Navarangpura Square, Rajkot",
                phone: "+91 96543 21098"
            },
            {
                name: "Karanpara Branch",
                area: "West Rajkot",
                lat: 22.2950,
                lng: 70.7750,
                address: "201, Fashion Hub, Karanpara, Rajkot",
                phone: "+91 95432 10987"
            },
            {
                name: "Dhobi Talao Branch",
                area: "South Rajkot",
                lat: 22.2820,
                lng: 70.7980,
                address: "503, Prime Tower, Dhobi Talao, Rajkot",
                phone: "+91 94321 09876"
            },
            {
                name: "Kutch Road Branch",
                area: "East Rajkot",
                lat: 22.2950,
                lng: 70.8150,
                address: "102, Shree Complex, Kutch Road, Rajkot",
                phone: "+91 93210 98765"
            }
        ];

        function initMap() {
            const rajkotCenter = [22.3039, 70.8022];
            
            const map = L.map('branchesMap').setView(rajkotCenter, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            branches.forEach((branch) => {
                const markerIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background-color: #d63384; border-radius: 50%; width: 30px; height: 30px; border: 3px solid white; display: flex; align-items: center; justify-content: center; font-size: 16px; color: white; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">📍</div>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36]
                });

                const marker = L.marker([branch.lat, branch.lng], { icon: markerIcon }).addTo(map);

                const popupContent = `
                    <div style="font-family: Poppins, sans-serif; min-width: 220px;">
                        <h4 style="margin: 0 0 3px 0; color: #111; font-weight: 600; font-size: 14px;">${branch.name}</h4>
                        <p style="margin: 2px 0; font-size: 11px; color: #d63384; font-weight: 500;">${branch.area}</p>
                        <hr style="margin: 6px 0; border: none; border-top: 1px solid #e8e8e8;">
                        <p style="margin: 5px 0 3px 0; font-size: 11px; color: #666;"><i class="fas fa-location-dot" style="color: #d63384; margin-right: 4px;"></i> ${branch.address}</p>
                        <p style="margin: 3px 0 8px 0; font-size: 11px; color: #666;"><i class="fas fa-phone" style="color: #d63384; margin-right: 4px;"></i> ${branch.phone}</p>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=${branch.lat},${branch.lng}" target="_blank" style="display: inline-block; background-color: #d63384; color: white; padding: 6px 12px; text-decoration: none; font-size: 11px; font-weight: 600; border-radius: 3px; margin-top: 5px;"><i class="fas fa-directions" style="margin-right: 4px;"></i>GET DIRECTIONS</a>
                    </div>
                `;

                marker.bindPopup(popupContent, { maxWidth: 300 });
            });
        }

        window.addEventListener('load', initMap);
    </script>
</section>

<?php include("footer.php"); ?>
</body>
</html>
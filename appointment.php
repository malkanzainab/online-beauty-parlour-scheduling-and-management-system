<?php
include 'config.php'; 
$page_title = "Book Appointment - Blush & Bloom";
include 'header.php';
$message = ""; 
$selected_branch = "";
$available_branches = [
    'Downtown Branch',
    'Akshar Marg Branch',
    'Navarangpura Branch',
    'Karanpara Branch',
    'Dhobi Talao Branch',
    'Kutch Road Branch'
];

if (!empty($_GET['branch']) && in_array($_GET['branch'], $available_branches, true)) {
    $selected_branch = $_GET['branch'];
}

// Handle package query param and map package details
$package = '';
$packageDetails = null;
$selected_service = '';
if (!empty($_GET['package'])) {
    $pkg = $_GET['package'];
    $packages = [
        'Basic' => [
            'price' => '₹11,000',
            'benefits' => '25% Off (6 months) · Extra Value: ₹2,750',
            'features' => ['Hair Services','Basic Facials','Massage']
        ],
        'Prime' => [
            'price' => '₹21,000',
            'benefits' => '30% Off (10 months) · Extra Value: ₹6,300',
            'features' => ['Advanced Hair Care','Premium Facials','Full Body Massage','Styling Services']
        ],
        'Silver' => [
            'price' => '₹42,000',
            'benefits' => '35% Off (12 months) · Extra Value: ₹14,700',
            'features' => ['All Prime Services','Spa Treatments','Bridal Makeup','Priority Booking']
        ],
        'Gold' => [
            'price' => '₹75,000',
            'benefits' => '40% Off (18 months) · Extra Value: ₹30,000',
            'features' => ['All Silver Services','Luxury Treatments','Personal Consultant','VIP Access']
        ],
        'Platinum' => [
            'price' => '₹1,00,000',
            'benefits' => '45% Off (18 months) · Extra Value: ₹45,000',
            'features' => ['All Gold Services','Exclusive Treatments','Home Service','Lifetime Benefits']
        ],
    ];

    if (isset($packages[$pkg])) {
        $package = $pkg;
        $packageDetails = $packages[$pkg];
        $selected_service = "Signature Package - " . $package;
    }
}

if (!empty($_GET['service']) && empty($selected_service)) {
    $selected_service = $_GET['service'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_now'])) {
    $name = $_POST['name']; // Matches HTML 'name' attribute
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $branch = $_POST['branch'];
    $msg = $_POST['message'];
    $postedPackage = isset($_POST['package']) ? $_POST['package'] : '';
    $offerPackage = isset($_POST['offer_package']) ? $_POST['offer_package'] : '';

    // Check if branch column exists, if not create it
    $columnCheck = $conn->query("SHOW COLUMNS FROM appointments LIKE 'branch'");
    if ($columnCheck && $columnCheck->num_rows === 0) {
        $conn->query("ALTER TABLE appointments ADD COLUMN branch VARCHAR(100) DEFAULT 'Downtown Branch' AFTER service");
    }

    // Check if package column exists, if not create it
    $packageColumnCheck = $conn->query("SHOW COLUMNS FROM appointments LIKE 'package'");
    if ($packageColumnCheck && $packageColumnCheck->num_rows === 0) {
        $conn->query("ALTER TABLE appointments ADD COLUMN package VARCHAR(255) DEFAULT NULL AFTER service");
    }

    // Determine which package to save
    $packageToSave = '';
    if (!empty($postedPackage)) {
        $packageToSave = $postedPackage; // Signature Package (Basic, Prime, Silver, Gold, Platinum)
    } elseif (!empty($offerPackage)) {
        $packageToSave = $offerPackage; // Offer package from offers page
    }

    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, package, branch, date, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $service, $packageToSave, $branch, $date, $msg);

    if ($stmt->execute()) {
        $appointment_id = $conn->insert_id;
        
        // Send confirmation email
        $to = $email;
        $subject = "Appointment Confirmation - Blush & Bloom";
        $email_message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #d63384 0%, #e85fa0 100%); color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .details { background: white; padding: 15px; margin: 10px 0; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>BLUSH & BLOOM</h1>
                    <p>Your Appointment is Confirmed!</p>
                </div>
                <div class='content'>
                    <h2>Hello $name,</h2>
                    <p>Thank you for booking with us! Your appointment has been received.</p>
                    
                    <div class='details'>
                        <h3>Appointment Details:</h3>
                        <p><strong>Appointment ID:</strong> #$appointment_id</p>
                        <p><strong>Service:</strong> $service</p>
                        " . (!empty($packageToSave) ? "<p><strong>Package:</strong> $packageToSave</p>" : "") . "
                        <p><strong>Branch:</strong> $branch</p>
                        <p><strong>Date:</strong> " . date('F j, Y', strtotime($date)) . "</p>
                        <p><strong>Status:</strong> <span style='color: #f0ad4e;'>Pending Confirmation</span></p>
                    </div>
                    
                    <p>Track your appointment status anytime: <a href='http://localhost/online-beauty-parlour-scheduling-and-management-system/track_appointment.php'>Track Here</a></p>
                    
                    <p>You will receive an email notification when your appointment is confirmed by our team.</p>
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
        
        $message = "Registration Successful! Confirmation email sent to $email"; 
        $selected_branch = $branch;
    } else {
        $message = "Error: Could not save your booking.";
    }
    $stmt->close();
}
?>

<section class="appointment-section"> 
    <div class="appointment-container">
        
        <div class="appointment-info-box">
            <div class="info-content">
                <span class="subtitle">RESERVE YOUR SPOT</span>
                <h1 class="serif-title">Book an Appointment</h1>
                <p class="description">Experience luxury treatments tailored just for you.</p>
                <div class="details">
                    <p><strong>Location:</strong> Rajkot, Gujarat</p>
                    <p><strong>Hours:</strong> Mon - Sun: 10am - 8pm</p>
                </div>
            </div>
        </div>

        <div class="appointment-form-box">
            <?php if (!empty($message)): ?>
               <div id="success-alert" class="success-msg">
                    <div><?php echo $message; ?></div>
                    <?php if (!empty($selected_branch)): ?>
                        <div style="margin-top: 6px; font-size: 13px;">
                            <strong>Selected Branch:</strong>
                            <?php echo htmlspecialchars($selected_branch); ?>
                        </div>
                    <?php endif; ?>
               </div>
            <?php endif; ?>

            <form action="" method="POST" class="appointment-form">
                <?php if (!empty($packageDetails)): ?>
                    <input type="hidden" name="package" value="<?php echo htmlspecialchars($package); ?>">
                <?php endif; ?>
                <?php if (!empty($_GET['offer'])): ?>
                    <input type="hidden" name="offer_package" value="<?php echo htmlspecialchars($_GET['offer']); ?>">
                <?php endif; ?>
                <input type="text" name="name" placeholder="Full Name" required>
                
                <div class="input-row">
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="phone" placeholder="Phone Number" required>
                    </div>
                </div>

                <select name="service" required>
                    <option value="" disabled <?php echo empty($selected_service) ? 'selected' : ''; ?>>Select Service</option>
                    <optgroup label="Signature Packages">
                        <option value="Signature Package - Basic" <?php echo $selected_service === 'Signature Package - Basic' ? 'selected' : ''; ?>>Signature Package - Basic</option>
                        <option value="Signature Package - Prime" <?php echo $selected_service === 'Signature Package - Prime' ? 'selected' : ''; ?>>Signature Package - Prime</option>
                        <option value="Signature Package - Silver" <?php echo $selected_service === 'Signature Package - Silver' ? 'selected' : ''; ?>>Signature Package - Silver</option>
                        <option value="Signature Package - Gold" <?php echo $selected_service === 'Signature Package - Gold' ? 'selected' : ''; ?>>Signature Package - Gold</option>
                        <option value="Signature Package - Platinum" <?php echo $selected_service === 'Signature Package - Platinum' ? 'selected' : ''; ?>>Signature Package - Platinum</option>
                    </optgroup>
                    <optgroup label="Offers">
                        <option value="Hair Treatment Package" <?php echo $selected_service === 'Hair Treatment Package' ? 'selected' : ''; ?>>Hair Treatment Package</option>
                        <option value="Bridal Makeup" <?php echo $selected_service === 'Bridal Makeup' ? 'selected' : ''; ?>>Bridal Makeup</option>
                        <option value="Facial & Skin Care" <?php echo $selected_service === 'Facial & Skin Care' ? 'selected' : ''; ?>>Facial & Skin Care</option>
                        <option value="Party Makeup" <?php echo $selected_service === 'Party Makeup' ? 'selected' : ''; ?>>Party Makeup</option>
                        <option value="Spa Combo" <?php echo $selected_service === 'Spa Combo' ? 'selected' : ''; ?>>Spa Combo</option>
                        <option value="Hair Coloring" <?php echo $selected_service === 'Hair Coloring' ? 'selected' : ''; ?>>Hair Coloring</option>
                        <option value="Loyalty Reward - First Visit" <?php echo $selected_service === 'Loyalty Reward - First Visit' ? 'selected' : ''; ?>>Loyalty Reward - First Visit</option>
                        <option value="Loyalty Reward - 5 Visits" <?php echo $selected_service === 'Loyalty Reward - 5 Visits' ? 'selected' : ''; ?>>Loyalty Reward - 5 Visits</option>
                        <option value="Loyalty Reward - VIP Member" <?php echo $selected_service === 'Loyalty Reward - VIP Member' ? 'selected' : ''; ?>>Loyalty Reward - VIP Member</option>
                        <option value="Loyalty Reward - Birthday Special" <?php echo $selected_service === 'Loyalty Reward - Birthday Special' ? 'selected' : ''; ?>>Loyalty Reward - Birthday Special</option>
                    </optgroup>
                    <optgroup label="Services">
                        <option value="Professional Make-Up" <?php echo $selected_service === 'Professional Make-Up' ? 'selected' : ''; ?>>Professional Make-Up</option>
                        <option value="Hair Styling & Colour" <?php echo $selected_service === 'Hair Styling & Colour' ? 'selected' : ''; ?>>Hair Styling & Colour</option>
                        <option value="Hair cutting & Spa" <?php echo $selected_service === 'Hair cutting & Spa' ? 'selected' : ''; ?>>Hair cutting & Spa</option>
                        <option value="Facial" <?php echo $selected_service === 'Facial' ? 'selected' : ''; ?>>Facial</option>
                        <option value="Waxing" <?php echo $selected_service === 'Waxing' ? 'selected' : ''; ?>>Waxing</option>
                        <option value="Manicure" <?php echo $selected_service === 'Manicure' ? 'selected' : ''; ?>>Manicure</option>
                        <option value="Padicure" <?php echo $selected_service === 'Padicure' ? 'selected' : ''; ?>>Padicure</option>
                        <option value="cosmetology" <?php echo $selected_service === 'cosmetology' ? 'selected' : ''; ?>>Cosmetology</option>
                        <option value="Nail Artistry" <?php echo $selected_service === 'Nail Artistry' ? 'selected' : ''; ?>>Nail Artistry</option>
                    </optgroup>
                </select>
                
                <select name="branch" required>
                    <option value="" disabled <?php echo empty($selected_branch) ? 'selected' : ''; ?>>Select Branch</option>
                    <option value="Downtown Branch" <?php echo $selected_branch === 'Downtown Branch' ? 'selected' : ''; ?>>Downtown Branch - University Road</option>
                    <option value="Akshar Marg Branch" <?php echo $selected_branch === 'Akshar Marg Branch' ? 'selected' : ''; ?>>Akshar Marg Branch - City Center</option>
                    <option value="Navarangpura Branch" <?php echo $selected_branch === 'Navarangpura Branch' ? 'selected' : ''; ?>>Navarangpura Branch - North Rajkot</option>
                    <option value="Karanpara Branch" <?php echo $selected_branch === 'Karanpara Branch' ? 'selected' : ''; ?>>Karanpara Branch - West Rajkot</option>
                    <option value="Dhobi Talao Branch" <?php echo $selected_branch === 'Dhobi Talao Branch' ? 'selected' : ''; ?>>Dhobi Talao Branch - South Rajkot</option>
                    <option value="Kutch Road Branch" <?php echo $selected_branch === 'Kutch Road Branch' ? 'selected' : ''; ?>>Kutch Road Branch - East Rajkot</option>
                </select>
                
                <input type="date" name="date" required>
                <textarea name="message" placeholder="Special requirements"></textarea>

                <button type="submit" name="book_now" class="book-now-btn">BOOK NOW</button>
            </form>
        </div>
    </div>
</section>
<script>
    // Wait for the window to finish loading
    window.addEventListener('load', function() {
        // Find the message element by its ID
        const alertBox = document.getElementById('success-alert');
        
        if (alertBox) {
            // Wait 3000 milliseconds (3 seconds)
            setTimeout(function() {
                // Apply a smooth fade out
                alertBox.style.transition = "opacity 0.5s ease";
                alertBox.style.opacity = "0";
                
                // Completely remove from layout after fade finishes
                setTimeout(function() {
                    alertBox.style.display = "none";
                }, 500);
            }, 3000); 
        }
    });
</script>
<?php include("footer.php"); ?>
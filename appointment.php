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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_now'])) {
    $name = $_POST['name']; // Matches HTML 'name' attribute
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $branch = $_POST['branch'];
    $msg = $_POST['message'];

    // Check if branch column exists, if not create it
    $columnCheck = $conn->query("SHOW COLUMNS FROM appointments LIKE 'branch'");
    if ($columnCheck && $columnCheck->num_rows === 0) {
        $conn->query("ALTER TABLE appointments ADD COLUMN branch VARCHAR(100) DEFAULT 'Downtown Branch' AFTER service");
    }

    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, branch, date, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $phone, $service, $branch, $date, $msg);

    if ($stmt->execute()) {
        $message = "Registration Successful! Check your Appointment Status Soon."; 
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
                    <option value="" disabled selected>Select Service</option>
                    <option value="Professional Make-Up">Professional Make-Up</option>
                    <option value="Hair Styling & Colour">Hair Styling & Colour</option>
                    <option value="Hair cutting & Spa">Hair cutting & Spa</option>
                    <option value="Facial">Facial</option>
                    <option value="Waxing">Waxing</option>
                    <option value="Manicure">Manicure</option>
                    <option value="Padicure">Padicure</option>
                    <option value="cosmetology">Cosmetology</option>
                    <option value="Nail Artistry">Nail Artistry</option>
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
<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
header {
    background: #ffffff !important;
    border-bottom: 1px solid #eee !important;
    position: sticky;
    top: 0;
    z-index: 999;
}
.logo {
    color: #000000 !important;
}
nav ul li a {
    color: #111 !important;
}
nav ul li a:hover {
    color: #d63384 !important;
}
.book-btn {
    border: 1px solid #000 !important;
    color: #000 !important;
    background: transparent !important;
}
.book-btn:hover {
    background: #000 !important;
    color: #fff !important;
}
.cart-link {
    color: #000 !important;
}
.cart-link:hover {
    color: #d63384 !important;
}
</style>

<header class="header">
    <div class="header-container">

        <div class="logo">BLUSH & BLOOM</div>

       <nav class="nav">
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="track.php">Track</a></li>
        <li><a href="offers.php">Offers</a></li>
        <li><a href="locate.php">Locate Us</a></li>
    </ul>
</nav>

        <div class="header-actions">
            <a href="appointment.php" class="book-btn">BOOK APPOINTMENT</a>
            
            <a href="cart.php" class="cart-link">
                <i class="fas fa-shopping-bag"></i>
                <?php 
                $count = 0;
                if (isset($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $count += $item['quantity'];
                    }
                }
                ?>
                <span class="cart-count"><?php echo $count; ?></span>
            </a>
        </div>
    </div>
</header>
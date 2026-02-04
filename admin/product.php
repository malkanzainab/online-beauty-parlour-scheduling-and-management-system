<?php
include 'config.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$msg = "";

// 1. Update Logic
if (isset($_POST['update_product'])) {
    $name = $conn->real_escape_string($_POST['pname']);
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $vol = $conn->real_escape_string($_POST['volume']);
    $img = $conn->real_escape_string($_POST['image']);

    $sql = "UPDATE products SET 
            product_name = '$name', 
            price = '$price', 
            category_id = '$cat', 
            volume = '$vol', 
            image_url = '$img' 
            WHERE id = $product_id";

    if ($conn->query($sql)) {
        header("Location: admin_products.php?msg=updated");
        exit();
    } else {
        $msg = "Error updating record: " . $conn->error;
    }
}

// 2. Fetch Existing Data
$res = $conn->query("SELECT * FROM products WHERE id = $product_id");
$product = $res->fetch_assoc();

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Edit Product | Blush & Bloom Admin</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="logo">ADMIN PANEL</div>

            <a href="dashboard.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <a href="appointments.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Appointments
            </a>

            <a href="products.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                <i class="fas fa-spa"></i> Manage Shop
            </a>

            <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-bag"></i> Customer Orders
            </a>


            <a href="customers.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Clients (CRM)
            </a>

            <hr style="border:0; border-top:1px solid #222; margin: 20px 30px;">

            <a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
            <a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </aside>

        <main class="main-content">
            <h1 class="section-title">Edit Product</h1>

            <div class="admin-form-container">
                <form action="" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="pname"
                                value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Price (₹)</label>
                            <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Volume</label>
                            <input type="text" name="volume" value="<?php echo $product['volume']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category">
                                <option value="1" <?php if ($product['category_id'] == 1)
                                    echo 'selected'; ?>>Nails
                                </option>
                                <option value="2" <?php if ($product['category_id'] == 2)
                                    echo 'selected'; ?>>Skincare
                                </option>
                                <option value="3" <?php if ($product['category_id'] == 3)
                                    echo 'selected'; ?>>Haircare
                                </option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Image Filename</label>
                            <input type="text" name="image" value="<?php echo $product['image_url']; ?>">
                        </div>
                    </div>
                    <button type="submit" name="update_product" class="submit-btn">SAVE CHANGES</button>
                    <a href="admin_products.php"
                        style="display:block; text-align:center; margin-top:15px; font-size:12px; color:#888;">Cancel</a>
                </form>
            </div>
        </main>
    </div>
</body>

</html>
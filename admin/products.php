<?php
// FIX: Include correct config path
include 'config.php';

// --- DELETE PRODUCT LOGIC ---
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    header("Location: products.php?msg=deleted");
    exit();
}

// --- ADD PRODUCT LOGIC ---
if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['pname']);
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $vol = $conn->real_escape_string($_POST['volume']);
    $img = $conn->real_escape_string($_POST['image']);

    $conn->query("INSERT INTO products (product_name, price, category_id, volume, image_url) VALUES ('$name', '$price', '$cat', '$vol', '$img')");
    header("Location: products.php?msg=added");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Inventory Management | Blush & Bloom</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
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
            <h1 class="section-title">Inventory Management</h1>

            <div class="admin-form-container">
                <h3 class="form-header">Add New Product</h3>
                <form action="" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="pname" placeholder="e.g. Desert Rose" required>
                        </div>
                        <div class="form-group">
                            <label>Price (₹)</label>
                            <input type="number" name="price" step="0.01" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Volume (e.g. 12ml)</label>
                            <input type="text" name="volume" placeholder="12ml">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category">
                                <option value="1">Nails</option>
                                <option value="2">Skincare</option>
                                <option value="3">Haircare</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Image Filename</label>
                            <input type="text" name="image" placeholder="product_image.jpg">
                        </div>
                    </div>
                    <button type="submit" name="add_product" class="submit-btn">UPDATE CATALOG</button>
                </form>
            </div>

            <div class="inventory-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 24px; margin: 0;">Existing Inventory
                    </h3>
                    <form method="GET" style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Search products..."
                            value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>"
                            style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 250px;">
                        <button type="submit" class="btn-action"
                            style="background: #333; color: white; border: none; cursor: pointer;">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $search_query = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
                        $sql = "SELECT p.*, c.name as cat_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.product_name LIKE '%$search_query%' 
            ORDER BY p.id DESC";

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                                ?>
                                <tr>
                                    <td>
                                        <img src="../images/<?php echo $row['image_url']; ?>" class="inventory-img"
                                            onerror="this.src='https://via.placeholder.com/60x75?text=Product'">
                                    </td>
                                    <td>
                                        <strong style="text-transform: uppercase; letter-spacing: 1px; color: #333;">
                                            <?php echo htmlspecialchars($row['product_name']); ?>
                                        </strong>
                                    </td>
                                    <td><span class="cat-tag"><?php echo htmlspecialchars($row['cat_name']); ?></span></td>
                                    <td><span style="font-weight: 600;">₹<?php echo number_format($row['price'], 0); ?></span>
                                    </td>

                                    <td>
                                        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn-action"
                                            style="margin-right: 15px; color: #333;">EDIT</a>
                                        <a href="products.php?delete=<?php echo $row['id']; ?>" class="delete-link"
                                            style="color: #ff4d4d;" onclick="return confirm('Are you sure?')">DELETE</a>
                                    </td>
                                </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center; padding: 40px;">No inventory items found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>
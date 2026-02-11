<?php
include 'config.php';

if (isset($_GET['ids'])) {
    $ids = explode(',', $_GET['ids']);
    $ids = array_map('intval', $ids);
    $ids_str = implode(',', $ids);
    
    $sql = "SELECT * FROM products WHERE id IN ($ids_str)";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        ?>
        <div class="comparison-table-container">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th class="feature-column">Feature</th>
                        <?php foreach ($products as $product): ?>
                            <th>
                                <div class="compare-product-header">
                                    <img src="images/<?php echo $product['image_url']; ?>" 
                                         alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/150x150?text=Product'">
                                </div>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="feature-column"><strong>Product Name</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Brand</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td><?php echo isset($product['brand']) ? $product['brand'] : 'N/A'; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Price</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td>
                                <?php 
                                if ($product['on_sale'] && isset($product['sale_price']) && $product['sale_price'] > 0) {
                                    echo '<span style="text-decoration: line-through; color: #999;">₹' . number_format($product['price'], 0) . '</span><br>';
                                    echo '<span style="color: #d63384; font-weight: bold;">₹' . number_format($product['sale_price'], 0) . '</span>';
                                } else {
                                    echo '₹' . number_format($product['price'], 0);
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Volume</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td><?php echo $product['volume']; ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Rating</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td>
                                <?php 
                                if (isset($product['rating'])) {
                                    $rating = $product['rating'];
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= floor($rating)) {
                                            echo '<i class="fas fa-star" style="color: #ffd700;"></i>';
                                        } elseif ($i - 0.5 <= $rating) {
                                            echo '<i class="fas fa-star-half-alt" style="color: #ffd700;"></i>';
                                        } else {
                                            echo '<i class="far fa-star" style="color: #ffd700;"></i>';
                                        }
                                    }
                                    echo ' ' . number_format($rating, 1);
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Stock</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td>
                                <?php 
                                if (isset($product['stock'])) {
                                    if ($product['stock'] > 0) {
                                        echo '<span style="color: green;">✓ In Stock</span>';
                                    } else {
                                        echo '<span style="color: red;">✗ Out of Stock</span>';
                                    }
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Status</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td>
                                <?php 
                                $badges = [];
                                if ($product['is_new']) $badges[] = '<span class="badge badge-new">NEW</span>';
                                if ($product['on_sale']) $badges[] = '<span class="badge badge-sale">SALE</span>';
                                echo !empty($badges) ? implode(' ', $badges) : '-';
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td class="feature-column"><strong>Action</strong></td>
                        <?php foreach ($products as $product): ?>
                            <td>
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="compare-add-to-cart" 
                                            onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['product_name']); ?>')">
                                        <i class="fas fa-shopping-bag"></i> Add to Bag
                                    </button>
                                <?php else: ?>
                                    <button class="compare-add-to-cart" disabled style="background: #ccc;">
                                        Out of Stock
                                    </button>
                                <?php endif; ?>
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                                   class="compare-view-details" target="_blank">
                                    View Details
                                </a>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php
    } else {
        echo '<p class="empty-compare">No products found for comparison.</p>';
    }
} else {
    echo '<p class="empty-compare">No products selected.</p>';
}

$conn->close();
?>

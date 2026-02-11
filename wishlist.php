<?php
// Wishlist management
session_start();

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Add to wishlist
if (isset($_GET['add'])) {
    $product_id = intval($_GET['add']);
    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;
        echo json_encode(['success' => true, 'count' => count($_SESSION['wishlist'])]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Already in wishlist']);
    }
    exit;
}

// Remove from wishlist
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    $key = array_search($product_id, $_SESSION['wishlist']);
    if ($key !== false) {
        unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Re-index
        echo json_encode(['success' => true, 'count' => count($_SESSION['wishlist'])]);
    }
    exit;
}

// Get wishlist count
if (isset($_GET['count'])) {
    echo json_encode(['count' => count($_SESSION['wishlist'])]);
    exit;
}

// Check if product is in wishlist
if (isset($_GET['check'])) {
    $product_id = intval($_GET['check']);
    echo json_encode(['inWishlist' => in_array($product_id, $_SESSION['wishlist'])]);
    exit;
}
?>

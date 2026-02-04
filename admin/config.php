<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// FIX: Point to the main config file in the parent directory
include '../config.php'; 

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php"); // Redirect to Login (index.php)
    exit();
}
?>
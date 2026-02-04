<?php
session_start();
// FIX: Point to parent config
include '../config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['user'];
    $password = $_POST['pass'];

    // Admin Credentials
    if ($username === "admin" && $password === "bloom123") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php"); // Redirect to Dashboard
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Blush & Bloom</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        body { background: #f9f7f4; display: flex; height: 100vh; align-items: center; justify-content: center; margin: 0; font-family: 'Poppins', sans-serif; }
        .login-box { background: #fff; padding: 50px; width: 100%; max-width: 400px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 8px; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: #333; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #d63384; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 style="margin-bottom: 20px;">ADMIN PORTAL</h2>
        <?php if($error): ?><p style="color:red; font-size:13px; margin-bottom:15px;"><?php echo $error; ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="user" placeholder="Username" required>
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit">LOGIN</button>
        </form>
        <p style="margin-top: 20px; font-size: 12px;"><a href="../index.php" style="color: #888; text-decoration: none;">← Back to Website</a></p>
    </div>
</body>
</html>
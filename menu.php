<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="menu-page">

<h1 id="welcome-text">🍽️ Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
<h2 id="menu-title">Our Delicious Menu</h2>

    <div id="menu" class="menu-container">
        <!-- Menu items will load dynamically here -->
    </div>

    <br>
    <a href="cart.php" class="cart-link">🛒 Go to Cart</a><br><br>
    <a href="backend/logout.php" class="logout-button">Logout 🚪</a>

    <script src="scripts.js"></script>
</body>
</html>

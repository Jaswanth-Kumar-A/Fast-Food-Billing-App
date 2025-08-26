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
    <title>Cart - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="cart-page">
    <h1>🛒 Your Cart</h1>

    <div id="cart" class="cart-container">
        <!-- Cart items will be shown here dynamically -->
    </div>

    <h2 id="total"></h2>

    <button onclick="placeOrder()" class="place-order-button">Place Order</button><br><br>
    <a href="menu.php">← Back to Menu</a><br><br>
    <a href="backend/logout.php" class="logout-button">Logout 🚪</a>

    <script src="scripts.js"></script>
</body>
</html>


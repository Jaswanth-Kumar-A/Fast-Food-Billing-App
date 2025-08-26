<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Orders - Admin - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>📋 All Customer Orders</h1>

    <div id="orders" class="orders-container">
        <!-- Orders will load dynamically here -->
    </div>

    <br><br>
    <a href="admin_dashboard.php" class="cart-link">← Back to Dashboard</a><br><br>
    <a href="backend/logout.php" class="logout-button">Logout 🚪</a>

    <script src="scripts.js"></script>
</body>
</html>

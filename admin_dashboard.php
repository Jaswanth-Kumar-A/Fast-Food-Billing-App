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
    <title>Admin Dashboard - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>🛠 Admin Dashboard</h1>

    <h2>Add New Menu Item</h2>
    <form action="backend/admin_add_item.php" method="POST">
        <input type="text" name="name" placeholder="Item Name" required><br><br>
        <textarea name="description" placeholder="Item Description" required></textarea><br><br>
        <input type="number" name="price" placeholder="Price" required><br><br>
        <select name="availability" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
        </select><br><br>
        <input type="text" name="image" placeholder="Image Filename (e.g., burger.png)" required><br><br>
        <button type="submit">Add Item</button>
    </form>

    <hr>

    <h2>Update/Delete Existing Menu Items</h2>
    <div id="menu_items"></div>

    <br><br>
    <a href="admin_orders.php" class="cart-link">View Customer Orders 📋</a><br><br>
    <a href="backend/logout.php" class="logout-button">Logout 🚪</a>

    <script src="scripts.js"></script>
</body>
</html>

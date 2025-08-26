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
    <title>Final Bill - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="payment-page">
   <h1 id="payment-success">✅ Payment Successful!</h1>

   <h2 id="final-bill-heading">Here’s Your Final Bill, <?php echo $_SESSION['user_name']; ?>! 🍔🛒</h2>

<div id="bill" class="bill-container">
    <table id="bill-table">
        <thead>
            <tr>
                <th>Item Name</th>
                <th>Price (₹)</th>
                <th>Quantity</th>
                <th>Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody id="bill-body">
            <!-- Bill rows will come here -->
        </tbody>
    </table>
</div>

<h2 id="grandTotal" style="margin-top: 20px;"></h2>

<hr>

<h2 id="feedback-heading">📝 Feedback</h2>
    <form action="backend/submit_feedback.php" method="POST">
        <textarea name="feedback" placeholder="Write your feedback here..." required></textarea><br><br>
        <label>Rate us: </label>
        <select name="rating" required>
            <option value="5">⭐ 5 - Excellent</option>
            <option value="4">⭐ 4 - Good</option>
            <option value="3">⭐ 3 - Average</option>
            <option value="2">⭐ 2 - Poor</option>
            <option value="1">⭐ 1 - Bad</option>
        </select><br><br>
        <button type="submit">Submit Feedback</button>
    </form>

    <br><br>
    <a href="menu.php" class="cart-link">← Order More Food</a><br><br>
    <a href="backend/logout.php" class="logout-button">Logout 🚪</a>

    <script src="scripts.js"></script>
</body>
</html>

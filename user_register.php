<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Registration - Fast Food Billing System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1>📝 Customer Registration</h1>

        <form action="backend/user_register_action.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required><br><br>
            <input type="email" name="email" placeholder="Email Address" required><br><br>
            <input type="text" name="phone" placeholder="Phone Number" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="index.html">Login Here</a></p>
    </div>
</body>
</html>

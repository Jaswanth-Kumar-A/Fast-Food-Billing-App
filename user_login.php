<?php
session_start();
include 'backend/db_connect.php';

// Get login data
$email = $_POST['email'];
$password = $_POST['password'];

// Check user in database
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['user_name'] = $row['name'];
    header("Location: menu.php"); // Redirect to Menu
} else {
    echo "<script>alert('Incorrect Email or Password!'); window.location.href='index.html';</script>";
}
?>

<?php
session_start();
include 'backend/db_connect.php';

// Get data from login form
$username = $_POST['username'];
$password = $_POST['password'];

// Check in database
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: admin_dashboard.php"); // Redirect to Admin Dashboard
} else {
    echo "<script>alert('Incorrect Admin Credentials!'); window.location.href='index.html';</script>";
}
?>

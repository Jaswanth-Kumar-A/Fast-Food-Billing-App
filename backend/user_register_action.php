<?php
include 'db_connect.php';

// Get user data from form
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];

// Check if email already exists
$check = "SELECT * FROM users WHERE email='$email'";
$res = $conn->query($check);

if ($res->num_rows > 0) {
    echo "<script>alert('Email already registered! Please login.'); window.location.href='../index.html';</script>";
} else {
    // Insert new user
    $sql = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$password')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration Successful! Please login now.'); window.location.href='../index.html';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

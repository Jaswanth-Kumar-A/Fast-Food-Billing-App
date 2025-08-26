<?php
$servername = "localhost";
$username = "root";       // Default for XAMPP
$password = "";           // No password in XAMPP by default
$dbname = "fast_food_billing_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

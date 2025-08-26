<?php
include 'db_connect.php';

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$availability = $_POST['availability'];
$image = $_POST['image'];

// Insert new menu item
$sql = "INSERT INTO menu_items (name, description, price, availability, image)
        VALUES ('$name', '$description', '$price', '$availability', '$image')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Item added successfully!'); window.location.href='../admin_dashboard.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>

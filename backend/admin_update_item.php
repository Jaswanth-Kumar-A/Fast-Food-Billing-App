<?php
include 'db_connect.php';

// Get update data
$item_id = $_POST['item_id'];
$price = $_POST['price'];
$availability = $_POST['availability'];

// Update item
$sql = "UPDATE menu_items SET price='$price', availability='$availability' WHERE item_id='$item_id'";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Item updated successfully!'); window.location.href='../admin_dashboard.php';</script>";
} else {
    echo "Error updating item: " . $conn->error;
}
?>

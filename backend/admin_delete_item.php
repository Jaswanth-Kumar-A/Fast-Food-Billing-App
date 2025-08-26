<?php
include 'db_connect.php';

// Get item id
$item_id = $_POST['item_id'];

// Delete item
$sql = "DELETE FROM menu_items WHERE item_id='$item_id'";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Item deleted successfully!'); window.location.href='../admin_dashboard.php';</script>";
} else {
    echo "Error deleting item: " . $conn->error;
}
?>

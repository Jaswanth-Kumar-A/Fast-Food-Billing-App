<?php
session_start();
include 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$items_list = $data['items_list'];
$total_amount = $data['total_amount'];
$tax_amount = $data['tax_amount'];
$total_with_tax = $data['total_with_tax'];
$user_id = $_SESSION['user_id'];

$sql = "INSERT INTO orders (user_id, items_list, total_amount, tax_amount, total_with_tax, payment_status)
        VALUES ('$user_id', '$items_list', '$total_amount', '$tax_amount', '$total_with_tax', 'Paid')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["message" => "Order placed successfully!"]);
} else {
    echo json_encode(["message" => "Failed to place order!"]);
}
?>

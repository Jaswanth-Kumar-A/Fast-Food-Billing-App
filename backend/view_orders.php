<?php
include 'db_connect.php';

$sql = "SELECT orders.order_id, users.name AS customer_name, orders.items_list, orders.total_with_tax, orders.payment_status, orders.order_date 
        FROM orders
        JOIN users ON orders.user_id = users.user_id
        ORDER BY orders.order_date DESC";

$result = $conn->query($sql);

$orders = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

echo json_encode($orders);
?>

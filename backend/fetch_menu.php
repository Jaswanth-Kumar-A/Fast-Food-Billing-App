<?php
include 'db_connect.php';

$sql = "SELECT * FROM menu_items WHERE availability='Available'";
$result = $conn->query($sql);

$menu = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $menu[] = $row;
    }
}

echo json_encode($menu);
?>

<?php
session_start();
include 'db_connect.php';

$user_id = $_SESSION['user_id'];
$feedback = $_POST['feedback'];
$rating = $_POST['rating'];

// Create feedback table if not exists
$sql_create = "CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    feedback TEXT,
    rating INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_create);

// Insert feedback
$sql = "INSERT INTO feedback (user_id, feedback, rating) VALUES ('$user_id', '$feedback', '$rating')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Thank you for your feedback!'); window.location.href='../menu.php';</script>";
} else {
    echo "Error saving feedback!";
}
?>

<?php
session_start();
session_unset(); // Clear all session variables
session_destroy(); // Destroy the session completely
header("Location: ../index.html"); // Redirect back to login page
exit();
?>

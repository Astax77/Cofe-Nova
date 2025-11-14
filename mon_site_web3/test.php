<?php
// Show all PHP errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include "db.php";

// Test the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected successfully!";
}
?>

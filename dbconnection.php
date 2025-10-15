<?php
// Database configuration
$servername = "localhost";   // Usually localhost
$username   = "root";        // MySQL username
$password   = "";            // MySQL password (empty for XAMPP)
$database   = "scp"; // Your database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to avoid encoding issues
$conn->set_charset("utf8");

?>

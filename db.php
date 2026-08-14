<?php
// Local XAMPP Server Credentials
$host     = "localhost";
$username = "root";
$password = "";
$database = "duka bora";
// Tell the server to use port 80443 instead of the default 3306, as set on XAMPP
$port = 80443;

// Initialize the mysqli connection instance
$conn = new mysqli($host, $username, $password, $database, $port);

// Verify if the connection was successful
if ($conn->connect_error) {
    // Terminate execution safely and show a clean error message
    die("Database connection failed: " . $conn->connect_error);
}

// Set the default storage charset to UTF-8 for proper text encoding
$conn->set_charset("utf8");
?>
<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$database = "users_database";


// Create connection
$conn = new mysqli($servername, $username, $password, $database);


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Optional: Set charset to avoid encoding issues
$conn->set_charset("utf8mb4");


// Success message (optional - remove in production)
// echo "Connected successfully";



<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Dynamic base URL detection
$project_folder = 'Travel_india'; 
define('BASE_URL', '/' . $project_folder . '/');

// Database configuration
$host = "localhost";
$user = "root";      // Default XAMPP/WAMP username
$pass = "";          // Default XAMPP/WAMP password is empty
$dbname = "travel_india";

// 1. Create the connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// 2. Check the connection
if (!$conn) {
    // If connection fails, stop the script and show the error
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4 to handle special characters (like the ₹ symbol)
mysqli_set_charset($conn, "utf8mb4");
?>
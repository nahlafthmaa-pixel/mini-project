<?php
// Database connection settings
$servername = "localhost";   // Change if your MySQL server is remote
$username   = "root";        // Your MySQL username
$password   = "";            // Your MySQL password
$dbname     = "note_sharing"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set proper charset (important for UTF-8 content)
$conn->set_charset("utf8mb4");
?>


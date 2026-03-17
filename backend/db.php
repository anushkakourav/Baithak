<?php
$host = "localhost";
$user = "root";
$pass = "anushka@1402"; // Default for XAMPP
$dbname = "baithak";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

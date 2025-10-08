<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP MySQL password
$dbname = "event_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

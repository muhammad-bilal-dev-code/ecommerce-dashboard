<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "ecommerce_db";

// Database Connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Connection Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
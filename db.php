<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "water_billing_db"; 

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to avoid issues with currency symbols like ₱
mysqli_set_charset($conn, "utf8");
?>
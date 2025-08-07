<?php
// config/db.php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "tealluxe";

// Create connection
$connect = new mysqli($host, $user, $pass, $dbname);

// Check
if ($connect->connect_error) {
    die("Database connection failed: " . $connect->connect_error);
}

// Use utf8mb4 for proper encoding
$connect->set_charset("utf8mb4");

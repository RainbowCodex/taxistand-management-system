<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "taxistand";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session once for all files
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
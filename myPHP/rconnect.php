<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "login"; // phpMyAdmin එකේ create කල DB නම

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Database Connection Failed: " . $conn->connect_error);
}
?>

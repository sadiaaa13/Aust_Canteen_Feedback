<?php
$host = "localhost";
$user = "feedback";
$pass = "sadia13islam";  // XAMPP default
$dbname = "feedback";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>

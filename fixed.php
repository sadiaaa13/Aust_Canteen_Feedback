<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

$host = "localhost";
$user = "feedback";
$pass = "sadia13islam";
$db   = "feedback";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);
    $sql = "UPDATE feedbacks SET status='fixed' WHERE id = $id";
    $conn->query($sql);
}

$conn->close();
header("Location: admin.php?msg=fixed");
exit;

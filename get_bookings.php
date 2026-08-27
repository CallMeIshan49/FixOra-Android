<?php
error_reporting(0);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

$user_id = $_POST['user_id'] ?? '';

if ($user_id === "all") {
    // Technician - সব বুকিং
    $sql = "SELECT * FROM bookings ORDER BY id DESC";
} else {
    // Customer - শুধু তার বুকিং
    $sql = "SELECT * FROM bookings WHERE user_id = '$user_id' ORDER BY id DESC";
}

$result = $conn->query($sql);
$bookings = array();

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode([
    "success" => true,
    "bookings" => $bookings
]);

$conn->close();
?>
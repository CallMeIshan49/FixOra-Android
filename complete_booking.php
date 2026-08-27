<?php
error_reporting(0);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

$booking_id = $_POST['booking_id'] ?? '';

if (empty($booking_id)) {
    echo json_encode(["success" => false, "message" => "Booking ID required"]);
    exit;
}

$sql = "UPDATE bookings SET status = 'Completed' WHERE id = '$booking_id'";
if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Booking Marked as Completed"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed"]);
}
$conn->close();
?>
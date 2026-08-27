<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include 'db_connect.php';

$user_id             = $_POST['user_id'] ?? '';
$service_id          = $_POST['service_id'] ?? '';
$service_name        = $_POST['service_name'] ?? '';
$booking_date        = $_POST['booking_date'] ?? '';
$booking_time        = $_POST['booking_time'] ?? '';
$address             = $_POST['address'] ?? '';
$problem_description = $_POST['problem_description'] ?? '';
$amount              = $_POST['amount'] ?? 0;

if (empty($user_id) || empty($service_id) || empty($booking_date)) {
    echo json_encode(["success" => false, "message" => "Required fields missing"]);
    exit;
}

$sql = "INSERT INTO bookings (user_id, service_id, service_name, booking_date, booking_time, address, problem_description, amount, status) 
        VALUES ('$user_id', '$service_id', '$service_name', '$booking_date', '$booking_time', '$address', '$problem_description', '$amount', 'Pending')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Booking successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Booking failed"]);
}

$conn->close();
?>
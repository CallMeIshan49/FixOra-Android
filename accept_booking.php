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

// 1. Booking status আপডেট
$sql = "UPDATE bookings SET status = 'Accepted' WHERE id = '$booking_id'";
$conn->query($sql);

// 2. Booking interogation করে warranty তৈরি
$result = $conn->query("SELECT * FROM bookings WHERE id = '$booking_id'");
if ($result->num_rows > 0) {
    $booking = $result->fetch_assoc();
    
    $service_name = $booking['service_name'];
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime('+30 days')); // 30 দিনের ওয়ারেন্টি

    $sql2 = "INSERT INTO warranties (booking_id, service_name, start_date, end_date) 
             VALUES ('$booking_id', '$service_name', '$start_date', '$end_date')";
    $conn->query($sql2);
}

echo json_encode(["success" => true, "message" => "Booking Accepted & Warranty Created"]);
$conn->close();
?>
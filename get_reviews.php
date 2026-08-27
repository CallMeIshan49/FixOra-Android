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
    // Get all reviews (for average calculation later)
    $sql = "SELECT r.*, u.name as customer_name 
            FROM reviews r 
            LEFT JOIN users u ON r.customer_id = u.id 
            ORDER BY r.created_at DESC";
} else {
    // Get review for a specific booking
    $sql = "SELECT r.*, u.name as customer_name 
            FROM reviews r 
            LEFT JOIN users u ON r.customer_id = u.id 
            WHERE r.booking_id = '$booking_id'";
}

$result = $conn->query($sql);
$reviews = array();

while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

echo json_encode([
    "success" => true,
    "reviews" => $reviews
]);

$conn->close();
?>
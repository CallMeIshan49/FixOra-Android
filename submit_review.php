<?php
error_reporting(0);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

$booking_id   = $_POST['booking_id'] ?? '';
$customer_id  = $_POST['customer_id'] ?? '';
$rating       = $_POST['rating'] ?? '';
$review       = $_POST['review'] ?? '';

if (empty($booking_id) || empty($customer_id) || empty($rating)) {
    echo json_encode(["success" => false, "message" => "Required fields missing"]);
    exit;
}

// Check if review already exists for this booking
$check = $conn->prepare("SELECT id FROM reviews WHERE booking_id = ?");
$check->bind_param("i", $booking_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "You have already reviewed this booking"]);
    $check->close();
    $conn->close();
    exit;
}
$check->close();

// Insert review
$stmt = $conn->prepare("INSERT INTO reviews (booking_id, customer_id, rating, review) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $booking_id, $customer_id, $rating, $review);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Review submitted successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to submit review"]);
}

$stmt->close();
$conn->close();
?>
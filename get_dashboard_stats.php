<?php
error_reporting(0);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

// Total bookings
$total = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];

// Pending
$pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'Pending'")->fetch_assoc()['total'];

// Accepted
$accepted = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'Accepted'")->fetch_assoc()['total'];

// Completed
$completed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'Completed'")->fetch_assoc()['total'];

// Average Rating
$ratingData = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews")->fetch_assoc();
$avgRating = $ratingData['avg_rating'] ? round($ratingData['avg_rating'], 1) : 0;
$totalReviews = $ratingData['total_reviews'] ?? 0;

echo json_encode([
    "success" => true,
    "stats" => [
        "total_bookings" => (int)$total,
        "pending" => (int)$pending,
        "accepted" => (int)$accepted,
        "completed" => (int)$completed,
        "avg_rating" => $avgRating,
        "total_reviews" => (int)$totalReviews
    ]
]);

$conn->close();
?>
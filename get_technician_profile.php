<?php
error_reporting(0);
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

$technician_id = $_POST['technician_id'] ?? '';

if (empty($technician_id)) {
    echo json_encode(["success" => false, "message" => "Technician ID required"]);
    exit;
}

// Get basic technician info
$stmt = $conn->prepare("SELECT id, name, email, phone, skill, experience, location, is_verified, is_available FROM users WHERE id = ? AND role = 'technician'");
$stmt->bind_param("i", $technician_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Technician not found"]);
    exit;
}

$tech = $result->fetch_assoc();
$stmt->close();

// Get average rating and total reviews
$ratingResult = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE technician_id = $technician_id OR booking_id IN (SELECT id FROM bookings WHERE status = 'Completed')");
$ratingData = $ratingResult->fetch_assoc();

$avgRating = $ratingData['avg_rating'] ? round($ratingData['avg_rating'], 1) : 0;
$totalReviews = $ratingData['total_reviews'] ?? 0;

// Get completed jobs count
$jobsResult = $conn->query("SELECT COUNT(*) as completed_jobs FROM bookings WHERE status = 'Completed'");
$jobsData = $jobsResult->fetch_assoc();
$completedJobs = $jobsData['completed_jobs'] ?? 0;

// Combine data
$tech['avg_rating'] = $avgRating;
$tech['total_reviews'] = $totalReviews;
$tech['completed_jobs'] = $completedJobs;

echo json_encode([
    "success" => true,
    "technician" => $tech
]);

$conn->close();
?>
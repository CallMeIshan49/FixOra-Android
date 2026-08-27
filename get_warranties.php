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

if (empty($user_id)) {
    echo json_encode(["success" => false, "message" => "User ID required"]);
    exit;
}

// ইউজারের বুকিংগুলোর warranty আনা
$sql = "SELECT w.* FROM warranties w 
        INNER JOIN bookings b ON w.booking_id = b.id 
        WHERE b.user_id = '$user_id' 
        ORDER BY w.id DESC";

$result = $conn->query($sql);
$warranties = array();

while ($row = $result->fetch_assoc()) {
    $warranties[] = $row;
}

echo json_encode([
    "success" => true,
    "warranties" => $warranties
]);

$conn->close();
?>
<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
include 'db_connect.php';

$result = $conn->query("SELECT * FROM services ORDER BY id ASC");
$services = array();

while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}

echo json_encode([
    "success" => true,
    "services" => $services
]);

$conn->close();
?>
<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// ১. ডাটাবেজ কানেকশন
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fixora_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);
    exit;
}

// ২. অ্যাপ থেকে আসা POST ডাটা ধরা
$booking_id     = $_POST['booking_id'] ?? '';
$customer_id    = $_POST['customer_id'] ?? '';
$amount         = $_POST['amount'] ?? 0;
$payment_method = $_POST['payment_method'] ?? 'Cash on Service';

if (empty($booking_id) || empty($customer_id)) {
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

$booking_id  = (int)$booking_id;
$customer_id = (int)$customer_id;
$amount      = (float)$amount;

// ৩. ট্রানজেকশন আইডি ও স্ট্যাটাস সেট করা
$transaction_id = "TXN" . time() . rand(100, 999);

if ($payment_method === "Mock Online Payment (bKash / Card)") {
    $payment_status = "Paid";
} else {
    $payment_status = "Pending";
}

// ৪. ডাটাবেজে ইনসার্ট করা
$sql = "INSERT INTO payments (booking_id, customer_id, amount, payment_method, payment_status, transaction_id) VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param(
    "iidsss",
    $booking_id,
    $customer_id,
    $amount,
    $payment_method,
    $payment_status,
    $transaction_id
);

// ৫. রেজাল্ট রিটার্ন করা
if ($stmt->execute()) {
    ob_clean();
    echo json_encode([
        "success" => true,
        "message" => "Payment recorded successfully",
        "payment_status" => $payment_status,
        "transaction_id" => $transaction_id
    ]);
} else {
    ob_clean();
    echo json_encode([
        "success" => false,
        "message" => "Payment failed: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
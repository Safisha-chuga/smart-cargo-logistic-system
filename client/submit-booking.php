<?php
session_start();

date_default_timezone_set('Africa/Dar_es_Salaam');
// Allow CORS if needed
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Read JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Simple check
if (!$data) {
    echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
    exit;
}

// Connect to MySQL (change values accordingly)
include '../db_config.php';

// Escape data
$bid = mysqli_real_escape_string($conn, $data['id']);
$uemail = mysqli_real_escape_string($conn, $data['email']);
$uphone = mysqli_real_escape_string($conn, $data['phonenumber']);
$pickupCity = mysqli_real_escape_string($conn, $data['pickupCity']);
$deliveryCity = mysqli_real_escape_string($conn, $data['deliveryCity']);
$pickupDate = mysqli_real_escape_string($conn, $data['pickupDate']);
$pickupTime = mysqli_real_escape_string($conn, $data['pickupTime']);
$cargoType = mysqli_real_escape_string($conn, $data['cargoType']);
$cargoWeight = mysqli_real_escape_string($conn, $data['cargoWeight']);
$truckType = mysqli_real_escape_string($conn, $data['truckType']);
$price = mysqli_real_escape_string($conn, $data['price']);
$status = mysqli_real_escape_string($conn, $data['status']);
$createdAt = mysqli_real_escape_string($conn, $data['createdAt']);

// Insert query
$sql = "INSERT INTO bookings (bid, uemail, uphone, pickupCity, deliveryCity, pickupDate, pickupTime, cargoType, cargoWeight, truckType, price, status, createdAt, da)
        VALUES ('$bid', '$uemail', '$uphone', '$pickupCity', '$deliveryCity', '$pickupDate', '$pickupTime', '$cargoType', '$cargoWeight', '$truckType', '$price', '$status', '$createdAt', 'none')";

if (mysqli_query($conn, $sql)) {
    $last_id = mysqli_insert_id($conn);
    echo json_encode(["status" => "success", "message" => "Booking saved", "id" => $last_id]);
} else {
    echo json_encode(["status" => "error", "message" => "Insert failed: " . mysqli_error($conn)]);
}

mysqli_close($conn);
?>

<?php
session_start();
include '../db_config.php'; // Your DB connection file

$bid = $_GET['bid'] ?? '';

$sql = "SELECT latitude, longitude FROM bookings WHERE bid = '$bid' ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        'lat' => (float)$row['latitude'],
        'lng' => (float)$row['longitude']
    ]);
} else {
    echo json_encode(['error' => 'No data found']);
}

mysqli_close($conn);
?>

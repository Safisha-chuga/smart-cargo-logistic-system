<?php
header('Content-Type: application/json');
include '../db_config.php'; // your db connection

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => true, 'message' => 'Invalid ID']);
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id");

if (!$query || mysqli_num_rows($query) == 0) {
    echo json_encode(['error' => true, 'message' => 'Booking not found']);
    exit;
}

$data = mysqli_fetch_assoc($query);
echo json_encode($data);
?>

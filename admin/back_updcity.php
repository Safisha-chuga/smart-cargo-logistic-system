<?php
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "track_db");

if (!$conn) {
    echo "Database connection failed.";
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents('php://input'), true);

$driverId = mysqli_real_escape_string($conn, $data['currentDriverId']);
$cname = mysqli_real_escape_string($conn, $data['cname']);
$km = mysqli_real_escape_string($conn, $data['km']);

// Optional: delete image file here if needed

$query = "UPDATE cities SET   name = '$cname', km = '$km' WHERE id = '$driverId'";
if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Deletion failed.']);
}

mysqli_close($conn);
?>

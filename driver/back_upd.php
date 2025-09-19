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

$bid = mysqli_real_escape_string($conn, $data['bid']);
$da = mysqli_real_escape_string($conn, $data['da']);
$em = mysqli_real_escape_string($conn, $data['em']);

if($da == 'pending' || $da == 'arrived'){
    $st = 0;
}
if($da == 'onroad'){
    $st = 1;
}

// Optional: delete image file here if needed

$query = "UPDATE bookings SET status = '$da' WHERE bid = '$bid'";
$query3 = mysqli_query($conn, "UPDATE drivers SET onjob = '$st' WHERE email = '$em'");
if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'assignment failed.']);
}

mysqli_close($conn);
?>

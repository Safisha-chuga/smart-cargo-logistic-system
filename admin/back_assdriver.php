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

if($ustat == 'available'){
    $st = 0;
}
if($ustat == 'busy'){
    $st = 1;
}

$query2 = mysqli_query($conn, "SELECT * FROM drivers WHERE email = '$da'");
$dv = mysqli_fetch_array($query2);
$gd = $dv['gid'];

// Optional: delete image file here if needed

$query = "UPDATE bookings SET   da = '$da', gid = '$gd' WHERE bid = '$bid'";
if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'assignment failed.']);
}

mysqli_close($conn);
?>

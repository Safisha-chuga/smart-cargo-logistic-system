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
$ufname = mysqli_real_escape_string($conn, $data['ufname']);
$ulname = mysqli_real_escape_string($conn, $data['ulname']);
$uemail = mysqli_real_escape_string($conn, $data['uemail']);
$uphone = mysqli_real_escape_string($conn, $data['uphone']);
$gid = mysqli_real_escape_string($conn, $data['gid']);
$ustat = mysqli_real_escape_string($conn, $data['ustat']);

if($ustat == 'available'){
    $st = 0;
}
if($ustat == 'busy'){
    $st = 1;
}

// Optional: delete image file here if needed

$query = "UPDATE drivers SET   email = '$uemail', firstname = '$ufname', lastname = '$ulname', mobile = '$uphone', onjob = '$st', gid = '$gid' WHERE id = '$driverId'";
if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Deletion failed.']);
}

mysqli_close($conn);
?>

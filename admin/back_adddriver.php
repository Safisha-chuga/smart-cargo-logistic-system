<?php
// header('Content-Type: text/plain');
header('Content-Type: application/json');

// Database connection
$conn = mysqli_connect("localhost", "root", "", "track_db");

if (!$conn) {
    echo "Database connection failed.";
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

$ufname = mysqli_real_escape_string($conn, $data['ufname']);
$ulname = mysqli_real_escape_string($conn, $data['ulname']);
$uemail = mysqli_real_escape_string($conn, $data['uemail']);
$uphone = mysqli_real_escape_string($conn, $data['uphone']);
$gid = mysqli_real_escape_string($conn, $data['gid']);
$urole = mysqli_real_escape_string($conn, $data['urole']);

$sql = "INSERT INTO drivers (email, password, firstname, lastname, mobile, onjob, gid) VALUES ('$uemail', '12345', '$ufname', '$ulname', '$uphone', '0', '$gid')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Driver added sucessfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Something went wrong']);
    // echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

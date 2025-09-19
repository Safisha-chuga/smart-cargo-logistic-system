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

$cname = mysqli_real_escape_string($conn, $data['cname']);
$km = mysqli_real_escape_string($conn, $data['km']);

$sql = "INSERT INTO cities (name, km) VALUES ('$cname', '$km')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'City added sucessfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Something went wrong']);
    // echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

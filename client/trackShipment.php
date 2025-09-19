<?php
session_start();
// Assuming you already have a connection to your database
include '../db_config.php';  // Include your database connection

// Read the raw POST data (assuming it's JSON)
$data = json_decode(file_get_contents("php://input"));

// Extract trackingId and email from the request
$trackingId = mysqli_real_escape_string($conn, $data->trackingId);
$email = mysqli_real_escape_string($conn, $data->email);

// Query the database to check if the tracking ID exists and its status
$sql = "SELECT status FROM bookings WHERE bid = '$trackingId' AND uemail = '$email'";
$result = mysqli_query($conn, $sql);

// Check if a record was found
if (mysqli_num_rows($result) > 0) {
    // Get the status from the result
    $row = mysqli_fetch_assoc($result);
    $av = 1;
    $status = $row['status'];

    // Return the status as JSON
    echo json_encode(['status' => $status, 'av' => $av]);
} else {
    // No matching record found, return an error status
    echo json_encode(['status' => 'not_found']);
}

mysqli_close($conn);
?>

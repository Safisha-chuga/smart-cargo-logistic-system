<?php
header('Content-Type: application/json');

// Check if POST data is received
if (isset($_POST['trackingId'])) {
    $trackingId = $_POST['trackingId'];

    // Connect to your DB
    include '../db_config.php';

    if (!$conn) {
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }

    // Basic query (sanitize your input!)
    $trackingId = mysqli_real_escape_string($conn, $trackingId);
    $query = "SELECT * FROM bookings WHERE bid = '$trackingId'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "No booking found"]);
    }

    mysqli_close($conn);
} else {
    echo json_encode(["error" => "No tracking ID provided"]);
}
?>

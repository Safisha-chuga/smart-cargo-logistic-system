<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Decode JSON body
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['cname']) || !isset($data['prc'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

$cname = $data['cname'];
$prc = floatval($data['prc']);

// Include DB config
include '../db_config.php';

// Connect using procedural MySQLi
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// Escape and query
$cname_safe = mysqli_real_escape_string($conn, $cname);
$sql = "SELECT km FROM cities WHERE name = '$cname_safe'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    $km = floatval($row['km']);
    $total = $km * $prc;

    echo json_encode(['status' => 'success', 'total' => $total]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'City not found']);
}

mysqli_close($conn);
?>

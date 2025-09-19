<?php
header('Content-Type: application/json');

include '../db_config.php';

$id = $_GET['id'] ?? '';

if ($id === '') {
    echo json_encode(['error' => 'Missing ID']);
    exit;
}

// Query driver table
$sql = "SELECT latitude, longitude, firstname, lastname, mobile, email FROM drivers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'lat' => (float)$row['latitude'],
        'lng' => (float)$row['longitude'],
        'name' => $row['firstname'] . ' ' . $row['lastname'],
        'email' => $row['email'],
        'mobile' => $row['mobile'],
        'speed' => rand(20, 80),
        'status' => rand(0, 1) ? 'Moving' : 'Stopped',
        'timestamp' => date('c')
    ]);
} else {
    echo json_encode(['error' => 'No driver found']);
}

$conn->close();
?>

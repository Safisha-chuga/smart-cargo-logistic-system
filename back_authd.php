<?php
session_start();
include 'db_config.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$email = mysqli_real_escape_string($conn, $email);
$password = mysqli_real_escape_string($conn, $password);

$query = "SELECT * FROM drivers WHERE email = '$email' AND password = '$password'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $_SESSION['d_id'] = $row['id'];
} else {
    echo "Invalid email or password.";
}

mysqli_close($conn);
?>

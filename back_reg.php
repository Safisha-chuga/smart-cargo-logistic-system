<?php
session_start();
include 'db_config.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$firstname = $_POST['firstname'] ?? '';
$lastname = $_POST['lastname'] ?? '';
$mobile = $_POST['mobile'] ?? '';

    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) < 1) {
        $query = "INSERT INTO users (email, password, firstname, lastname, mobile, role) VALUES ('$email', '$password', '$firstname', '$lastname', '$mobile', '2')";
        $result = mysqli_query($conn, $query);
        echo "success";
    } else {
        echo "Invalid request.";
    }

mysqli_close($conn);
?>

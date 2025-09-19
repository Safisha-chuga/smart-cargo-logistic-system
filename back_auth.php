<?php
session_start();
include 'db_config.php';

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$portal = $_POST['portal'] ?? '';

$email = mysqli_real_escape_string($conn, $email);
$password = mysqli_real_escape_string($conn, $password);
$portal = mysqli_real_escape_string($conn, $portal);

if($portal == 'admin' || $portal == 'service'){
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        if($row['role']==1){
            $_SESSION['admin_id'] = $row['id'];
        }
        if($row['role']==2){
            $_SESSION['user_id'] = $row['id'];
        }    
        echo "success";
    } else {
        echo "Invalid email or password.";
    }
}
if($portal == 'driver'){
    $query = "SELECT * FROM drivers WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION['d_id'] = $row['id'];
        echo "success";
    } else {
        echo "Invalid email or password.";
    }
}

mysqli_close($conn);
?>

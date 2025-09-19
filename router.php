<?php
session_start();

if(isset($_SESSION['admin_id'])){
    header("location: ./admin/dashboard.php");
}
elseif(isset($_SESSION['user_id'])){
    header("location: ./client/dashboard.php");
}
elseif(isset($_SESSION['d_id'])){
    header("location: ./driver/bookings.php");
}
else{
    session_abort();
    session_destroy();
    header("location: ./login.html");
}

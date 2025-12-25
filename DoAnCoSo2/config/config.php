<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "shop_db";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>
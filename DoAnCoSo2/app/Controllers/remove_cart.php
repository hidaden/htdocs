<?php
session_start();
include "../../config/config.php";

if (!isset($_SESSION['username'])) {
    echo "NOT_LOGIN";
    exit;
}

if (!isset($_POST['cart_id'])) {
    echo "NO_DATA";
    exit;
}

$cart_id = intval($_POST['cart_id']);

mysqli_query($conn, "DELETE FROM cart WHERE id = $cart_id");

echo "SUCCESS";

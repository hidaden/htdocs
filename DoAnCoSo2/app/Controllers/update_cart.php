<?php
session_start();
include "../../config/config.php";

if (!isset($_SESSION['username'])) {
    echo "NOT_LOGIN";
    exit;
}

if (!isset($_POST['cart_id']) || !isset($_POST['action'])) {
    echo "NO_DATA";
    exit;
}

$cart_id = intval($_POST['cart_id']);
$action = $_POST['action'];

if ($action == "increase") {
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE id = $cart_id");
} elseif ($action == "decrease") {
    // Không cho giảm dưới 1
    mysqli_query($conn, "UPDATE cart SET quantity = CASE WHEN quantity > 1 THEN quantity - 1 ELSE 1 END WHERE id = $cart_id");
}

echo "SUCCESS";

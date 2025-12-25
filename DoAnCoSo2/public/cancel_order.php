<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("NOT_LOGIN");
}

if (!isset($_GET['id'])) {
    die("NO_ORDER_ID");
}

$order_id = intval($_GET['id']);
$username = $_SESSION['username'];

// Lấy đơn hàng thuộc user
$sql = "SELECT * FROM orders WHERE id=$order_id AND username='$username'";
$order = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (!$order) {
    die("ORDER_NOT_FOUND");
}

// Chỉ hủy được đơn pending
if ($order['status'] !== 'pending') {
    die("CANNOT_CANCEL");
}

// Hủy đơn
mysqli_query($conn, "UPDATE orders SET status='cancel' WHERE id=$order_id");

header("Location: my_orders.php?cancel=success");
exit;
?>

<?php
session_start();
include "../../config/config.php";  // trở về thư mục gốc rồi vào config

if (!isset($_SESSION['username'])) {
    echo "NOT_LOGIN";
    exit;
}

if (!isset($_POST['product_id'])) {
    echo "NO_PRODUCT";
    exit;
}

$username = $_SESSION['username'];
$product_id = intval($_POST['product_id']);

// Kiểm tra sản phẩm đã có trong giỏ chưa
$sql = "SELECT * FROM cart WHERE username='$username' AND product_id=$product_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Tăng số lượng
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 
                         WHERE username='$username' AND product_id=$product_id");
} else {
    // Thêm mới
    mysqli_query($conn, "INSERT INTO cart(username, product_id, quantity)
                         VALUES('$username', $product_id, 1)");
}

echo "SUCCESS";

<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("Bạn chưa đăng nhập!");
}

$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment = $_POST['payment'];

    // Lấy giỏ hàng
    $sqlCart = "SELECT * FROM cart WHERE username = '$username'";
    $cartResult = mysqli_query($conn, $sqlCart);

    if (mysqli_num_rows($cartResult) == 0) {
        die("Giỏ hàng trống!");
    }

    // Tính tổng tiền
    $total = 0;
    while ($item = mysqli_fetch_assoc($cartResult)) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM products WHERE id=$product_id"));

        $total += $product['price'] * $quantity;
    }

    // 1. Lưu vào bảng orders
    $sqlOrder = "INSERT INTO orders(username, fullname, phone, address, payment_method, total_amount)
                 VALUES ('$username', '$fullname', '$phone', '$address', '$payment', $total)";

    mysqli_query($conn, $sqlOrder);

    $order_id = mysqli_insert_id($conn); // Lấy ID đơn hàng vừa tạo

    // 2. Lưu từng sản phẩm vào order_items
    mysqli_data_seek($cartResult, 0); // Trả con trỏ về đầu để đọc lại

    while ($item = mysqli_fetch_assoc($cartResult)) {

        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        $price = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM products WHERE id=$product_id"))['price'];

        $sqlItem = "INSERT INTO order_items(order_id, product_id, quantity, price)
                    VALUES ($order_id, $product_id, $quantity, $price)";
        mysqli_query($conn, $sqlItem);
    }

    // 3. Xóa giỏ hàng của user
    mysqli_query($conn, "DELETE FROM cart WHERE username='$username'");

    // 4. Chuyển sang trang thành công
    header("Location: order_success.php?order_id=$order_id");
    exit;
}
?>

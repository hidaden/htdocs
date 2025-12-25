<?php
session_start();
if (!isset($_GET['order_id'])) die("Không tìm thấy đơn hàng!");
$order_id = $_GET['order_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>

<style>
    body {
        background: #f5f5f7;
        font-family: 'Roboto', sans-serif;
    }
    .success-box {
        max-width: 600px;
        margin: 120px auto;
        background: white;
        padding: 40px;
        text-align: center;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    h2 {
        color: #27ae60;
        font-size: 28px;
        margin-bottom: 15px;
    }
    a {
        display: inline-block;
        padding: 12px 22px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        margin-top: 20px;
    }
</style>

</head>
<body>

<div class="success-box">
    <h2>🎉 Đặt hàng thành công!</h2>
    <p>Cảm ơn bạn đã mua hàng.</p>
    <p>Mã đơn hàng của bạn:</p>
    <h2>#<?= $order_id ?></h2>

    <a href="index.php">Quay lại trang chủ</a>
</div>

</body>
</html>

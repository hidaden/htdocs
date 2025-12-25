<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("Bạn chưa đăng nhập!");
}

if (!isset($_GET['id'])) {
    die("Không tìm thấy đơn hàng!");
}

$order_id = intval($_GET['id']);
$username = $_SESSION['username'];

$order = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT * FROM orders WHERE id=$order_id AND username='$username'"
));

if (!$order)
    die("Đơn hàng không tồn tại!");

$items = mysqli_query(
    $conn,
    "SELECT order_items.*, products.name, products.image 
     FROM order_items 
     JOIN products ON order_items.product_id = products.id
     WHERE order_id=$order_id"
);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>

    <style>
        body {
            background: #f5f5f7;
            font-family: Roboto;
        }

        .detail-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 26px;
        }

        .product-item {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .product-item img {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            margin-right: 15px;
            object-fit: cover;
        }

        .total {
            text-align: right;
            font-size: 22px;
            margin-top: 20px;
            font-weight: bold;
            color: #e67e22;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="detail-container">

        <h2>Chi tiết đơn hàng #<?= $order_id ?></h2>
        <p><b>Ngày đặt:</b> <?= date("d/m/Y H:i", strtotime($order['created_at'])) ?></p>
        <p><b>Người nhận:</b> <?= $order['fullname'] ?></p>
        <p><b>Địa chỉ:</b> <?= $order['address'] ?></p>
        <p><b>Thanh toán:</b> <?= $order['payment_method'] ?></p>

        <hr>

        <?php while ($row = mysqli_fetch_assoc($items)): ?>
            <div class="product-item">
                <img src="<?= $row['image'] ?>">
                <div>
                    <h4><?= $row['name'] ?></h4>
                    <p>Số lượng: <?= $row['quantity'] ?></p>
                    <p>Giá: <?= number_format($row['price']) ?>₫</p>
                </div>
            </div>
        <?php endwhile; ?>

        <div class="total">
            Tổng tiền: <?= number_format($order['total_amount']) ?>₫
        </div>

        <a class="back-btn" href="my_orders.php">← Quay lại danh sách đơn hàng</a>

    </div>

</body>

</html>
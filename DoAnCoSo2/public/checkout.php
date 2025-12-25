<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("Bạn cần đăng nhập để vào trang thanh toán!");
}

$username = $_SESSION['username'];

$sql = "SELECT 
            cart.id AS cart_id,
            cart.quantity,
            products.name,
            products.price,
            products.image
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.username = '$username'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f5f5f7;
            font-family: "Roboto", sans-serif;
        }

        .checkout-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .product-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .product-item img {
            width: 80px;
            height: 80px;
            margin-right: 15px;
            border-radius: 10px;
            border: 1px solid #ccc;
            object-fit: cover;
        }

        .product-info {
            flex: 1;
        }

        .product-info h4 {
            margin: 0;
            font-size: 18px;
        }

        .product-info span {
            color: #d0021b;
            font-weight: bold;
        }

        .product-total {
            font-size: 20px;
            text-align: right;
            margin-top: 15px;
            font-weight: bold;
            color: #e67e22;
        }

        .checkout-form {
            margin-top: 25px;
        }

        .checkout-form label {
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .checkout-form input,
        .checkout-form select,
        .checkout-form textarea {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            margin-bottom: 18px;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        .checkout-form input:focus,
        .checkout-form textarea:focus {
            border-color: #007bff;
        }

        .place-order-btn {
            width: 100%;
            padding: 14px;
            font-size: 20px;
            background: linear-gradient(45deg, #ff7300, #ff3b2f);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 14px rgba(255, 94, 0, 0.35);
        }

        .place-order-btn:hover {
            transform: translateY(-3px);
        }
    </style>
</head>

<body>

    <?php include "../app/Views/header.php"; ?>

    <div class="checkout-container">

        <h2><i class="fa-solid fa-credit-card"></i> Thanh toán</h2>

        <!-- =================== DANH SÁCH SẢN PHẨM =================== -->
        <?php
        if (isset($_GET['buy_now'])) {
            $pid = intval($_GET['buy_now']);
            $result = mysqli_query($conn, "
        SELECT id, name, price, image FROM products WHERE id=$pid
    ");
        }

        $total = 0;
        while ($row = mysqli_fetch_assoc($result)):
            $sub = $row['price'] * 1;
            $total += $sub;
            ?>

            <div class="product-item">
                <img src="<?= $row['image'] ?>" alt="">
                <div class="product-info">
                    <h4><?= $row['name'] ?></h4>
                    <small>Số lượng: 1</small><br>
                    <span><?= number_format($row['price']) ?>₫</span>
                </div>
                <div style="font-weight:bold;"><?= number_format($sub) ?>₫</div>
            </div>

        <?php endwhile; ?>

        <div class="product-total">
            Tổng thanh toán: <span><?= number_format($total) ?>₫</span>
        </div>

        <!-- =================== FORM THANH TOÁN =================== -->
        <form class="checkout-form" action="process_order.php" method="POST">

            <h3 style="margin-bottom: 15px; margin-right: 15px;">Thông tin người nhận</h3>

            <label>Họ và tên</label>
            <input type="text" name="fullname" required>

            <label>Số điện thoại</label>
            <input type="text" name="phone" required>

            <label>Địa chỉ giao hàng</label>
            <textarea name="address" required></textarea>

            <label>Phương thức thanh toán</label>
            <select name="payment">
                <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                <option value="MOMO">Ví MoMo</option>
                <option value="BANK">Chuyển khoản ngân hàng</option>
            </select>

            <button class="place-order-btn">Đặt hàng ngay</button>
        </form>

    </div>

</body>

</html>
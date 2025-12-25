<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("Bạn cần đăng nhập để xem giỏ hàng!");
}

$username = $_SESSION['username'];

$sql = "SELECT 
            cart.id AS cart_id,
            cart.quantity,
            products.id AS product_id,
            products.name,
            products.price,
            products.old_price,
            products.discount,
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
    <title>Giỏ hàng</title>

    <!-- Font & Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="assets/js/cart_actions.js" defer></script>

    <style>
        body {
            background: #f5f5f7;
            font-family: "Roboto", sans-serif;
        }

        .cart-container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
            transition: 0.2s;
        }

        .cart-item:hover {
            background: #fafafa;
            border-radius: 12px;
            padding-left: 10px;
        }

        .cart-item img {
            width: 95px;
            height: 95px;
            object-fit: cover;
            border-radius: 12px;
            margin-right: 18px;
            border: 1px solid #ddd;
        }

        .cart-info {
            flex: 1;
        }

        .cart-info h3 {
            font-size: 18px;
            margin-bottom: 6px;
            color: #333;
        }

        .cart-info p {
            color: #d0021b;
            font-weight: bold;
            font-size: 17px;
        }

        .qty-box {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .qty-btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f1f1;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            color: #555;
            transition: 0.2s;
            border: 1px solid #ccc;
        }

        .qty-btn:hover {
            background: #007bff;
            color: white;
        }

        .qty {
            min-width: 28px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }

        .remove-btn {
            color: #ff3b30;
            cursor: pointer;
            font-size: 15px;
            margin-left: 10px;
            text-decoration: underline;
            transition: 0.2s;
        }

        .remove-btn:hover {
            color: #d00000;
        }

        .item-total {
            width: 150px;
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        /* Total price box */
        .total-box {
            margin-top: 25px;
            padding: 20px;
            background: #fff4e6;
            border: 1px solid #ffd8a8;
            border-radius: 12px;
            font-size: 22px;
            color: #d35400;
            font-weight: bold;
            text-align: right;
        }

        /* Checkout button */
        .checkout-btn {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(45deg, #ff7300, #ff3b2f);
            color: white;
            font-size: 20px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 14px rgba(255, 91, 0, 0.3);
            transition: 0.3s;
        }

        .checkout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 91, 0, 0.45);
        }
    </style>

</head>

<body>

    <?php include "../app/Views/header.php"; ?>

    <div class="cart-container">

        <h2><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng của bạn</h2>

        <?php
        $total = 0;
        while ($row = mysqli_fetch_assoc($result)):
            $item_total = $row['price'] * $row['quantity'];
            $total += $item_total;
            ?>

            <div class="cart-item" data-cart-id="<?= $row['cart_id'] ?>" data-price="<?= $row['price'] ?>">

                <img src="<?= $row['image'] ?>">

                <div class="cart-info">
                    <h3><?= $row['name'] ?></h3>
                    <p><?= number_format($row['price']) ?>₫</p>

                    <div class="qty-box">
                        <span class="qty-btn decrease">−</span>
                        <span class="qty"><?= $row['quantity'] ?></span>
                        <span class="qty-btn increase">+</span>

                        <span class="remove-btn">Xóa</span>
                    </div>
                </div>

                <div class="item-total"><?= number_format($item_total) ?>₫</div>

            </div>

        <?php endwhile; ?>

        <div class="total-box">
            Tổng tiền: <span id="total-price"><?= number_format($total) ?>₫</span>
        </div>

        <a href="checkout.php">
            <button class="checkout-btn">Mua ngay</button>
        </a>


    </div>

</body>

</html>
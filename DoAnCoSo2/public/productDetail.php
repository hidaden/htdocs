<?php
include "../config/config.php";
if (!isset($_GET['id']))
    die("Không tìm thấy sản phẩm!");

$id = intval($_GET['id']);
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
$detail = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM product_detail WHERE id=$id"));
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= $product['name'] ?></title>

    <link rel="stylesheet" href="assets/css/stylee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ==================== DETAIL PAGE BEAUTIFUL UI ===================== */

        .detail-wrapper {
            max-width: 1250px;
            margin: 20px auto;
        }

        /* ----------- TOP SECTION (IMAGE + INFO) ----------- */
        .detail-box {
            display: flex;
            gap: 25px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .detail-left {
            width: 40%;
        }

        .detail-left img {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #eee;
            background: #fff;
            padding: 5px;
        }

        .detail-right {
            width: 60%;
            padding-right: 20px;
        }

        .detail-title {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .detail-rating i {
            color: #ff9d00;
        }

        .detail-price-block {
            margin-top: 15px;
            padding: 15px 20px;
            background: #fff8e6;
            border: 1px solid #ffd08a;
            border-radius: 10px;
        }

        .detail-price-new {
            font-size: 34px;
            font-weight: 800;
            color: #d0021b;
        }

        .detail-price-old {
            font-size: 18px;
            text-decoration: line-through;
            margin-left: 12px;
            color: #888;
        }

        .discount-badge {
            display: inline-block;
            font-size: 15px;
            color: white;
            background: #ff3b30;
            padding: 4px 10px;
            border-radius: 6px;
            margin-left: 12px;
            font-weight: bold;
        }

        .benefit-box {
            margin-top: 18px;
            background: #f1f8ff;
            border: 1px solid #c7e2ff;
            padding: 15px;
            border-radius: 10px;
        }

        .benefit-box h3 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #007bff;
        }

        .benefit-box ul {
            padding-left: 20px;
        }

        .benefit-box li {
            margin-bottom: 6px;
        }

        .btn-buy-now {
            margin-top: 20px;
            background: linear-gradient(90deg, #ff930f, #ff4b2b);
            border: none;
            padding: 15px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 20px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(255, 94, 0, 0.3);
            transition: 0.25s ease;
        }

        .btn-buy-now:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        /* ----------- SECTION BELOW ----------- */
        .detail-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            border: 1px solid #eee;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .detail-section h2 {
            margin-bottom: 15px;
            font-size: 24px;
        }

        .spec-box {
            background: #fafafa;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #eaeaea;
        }

        .btn-add-cart {
            margin-top: 12px;
            background: #0a84ff;
            border: none;
            padding: 14px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.25);
            transition: 0.25s ease;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }
    </style>

</head>

<body>
    <?php
    include "../config/config.php";
    include "../app/Views/header.php"; ?>


    <div class="detail-wrapper">

        <!-- ====================================== PAGE ===================================== -->
        <div class="detail-wrapper">

            <!-- ================== TOP BOX ================== -->
            <div class="detail-box">

                <!-- LEFT IMAGE -->
                <div class="detail-left">
                    <img src="<?= $product['image'] ?>">
                </div>

                <!-- RIGHT INFO -->
                <div class="detail-right">

                    <div class="detail-title"><?= $product['name'] ?></div>

                    <div class="detail-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fa-solid fa-star"
                                style="color:<?= $i <= $product['rating'] ? '#ff9d00' : '#ddd' ?>"></i>
                        <?php endfor; ?>
                        (<?= $product['rating'] ?>/5)
                    </div>

                    <div class="detail-price-block">
                        <span class="detail-price-new"><?= number_format($product['price']) ?>₫</span>
                        <span class="detail-price-old"><?= number_format($product['old_price']) ?>₫</span>
                        <span class="discount-badge">-<?= $product['discount'] ?>%</span>
                    </div>

                    <div class="benefit-box">
                        <h3><i class="fa-solid fa-gift"></i> Ưu đãi hôm nay</h3>
                        <ul>
                            <li>Giảm thêm 5% khi thanh toán qua ví điện tử</li>
                            <li>Miễn phí giao hàng nhanh trong 2 giờ</li>
                            <li>Bảo hành 12 tháng chính hãng</li>
                        </ul>
                    </div>
                    <form action="checkout.php" method="GET">
                        <input type="hidden" name="buy_now" value="<?= $product['id'] ?>">
                        <button type="submit" class="btn-buy-now">
                            MUA NGAY <i class="fa-solid fa-bolt"></i>
                        </button>
                    </form>

                    <button class="btn-add-cart" >
                        <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                    </button>


                </div>

            </div>

            <!-- ================== DESCRIPTION ================== -->
            <div class="detail-section">
                <h2>Mô tả sản phẩm</h2>
                <p><?= $detail && $detail['description'] ? nl2br($detail['description']) : "Chưa có mô tả." ?></p>
            </div>

            <!-- ================== SPECIFICATION ================== -->
            <div class="detail-section">
                <h2>Thông số kỹ thuật</h2>
                <div class="spec-box">
                    <?= $detail && $detail['specifications'] ? nl2br($detail['specifications']) : "Chưa có thông số." ?>
                </div>
            </div>

            <!-- ================== BRAND ================== -->
            <div class="detail-section">
                <h2>Thương hiệu</h2>
                <p><?= $detail && $detail['brand'] ? $detail['brand'] : "Chưa cập nhật." ?></p>
            </div>

            <!-- ================== WARRANTY ================== -->
            <div class="detail-section" style="margin-bottom: 40px;">
                <h2>Bảo hành</h2>
                <p><?= $detail && $detail['warranty'] ? $detail['warranty'] : "Chưa có thông tin bảo hành." ?></p>
            </div>

        </div>
        <script>
            const CURRENT_PRODUCT_ID = <?= $product['id'] ?>;
        </script>

        <!-- Chỉ load file js chuyên về giỏ hàng -->
        <script src="assets/js/cart.js"></script>

</body>

</html>
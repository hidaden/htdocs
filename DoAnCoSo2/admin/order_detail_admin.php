<?php
session_start();
include "../config/config.php";

if (!isset($_GET['id'])) {
    die("Thiếu ID đơn hàng!");
}

$order_id = intval($_GET['id']);

/* =============================
   LẤY THÔNG TIN ĐƠN HÀNG
   ============================= */
$sql = "
SELECT orders.*, 
       users.username
FROM orders
LEFT JOIN users ON users.username = orders.username
WHERE orders.id = $order_id
";

$order = mysqli_fetch_assoc(mysqli_query($conn, $sql));
if (!$order) {
    die("Đơn hàng không tồn tại!");
}

$status = $order["status"];

/* =============================
   LẤY DANH SÁCH SẢN PHẨM TRONG ĐƠN
   ============================= */
$items_sql = "
SELECT order_items.*, products.name, products.image, products.price
FROM order_items
LEFT JOIN products ON products.id = order_items.product_id
WHERE order_items.order_id = $order_id
";

$items = mysqli_query($conn, $items_sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?= $order_id ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="stylee_admin.css">
</head>

<body>

    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fa-solid fa-mobile-screen"></i>
                <span>Admin</span>
            </div>

            <ul class="menu">
                <li><a href="home_admin.php"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                <li><a href="products.php"><i class="fa-solid fa-box"></i> Sản phẩm</a></li>
                <li><a href="orders_admin.php" class="active"><i class="fa-solid fa-cart-shopping"></i> Đơn hàng</a>
                </li>
            </ul>

            <div class="bottom">
                <i class="fa-solid fa-user-shield"></i> Xin chào, Admin
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">

            <div class="box">
                <h2>📄 Chi tiết đơn hàng #<?= $order_id ?></h2>

                <a href="orders_admin.php" class="btn btn-default" style="margin-bottom: 15px;">
                    <i class="fa fa-arrow-left"></i> Quay lại
                </a>

                <!-- THÔNG TIN KHÁCH -->
                <h3>👤 Thông tin khách hàng</h3>
                <p><b>Họ tên:</b> <?= $order['fullname'] ?></p>
                <p><b>Số điện thoại:</b> <?= $order['phone'] ?></p>
                <p><b>Địa chỉ:</b> <?= $order['address'] ?></p>
                <p><b>Username:</b> <?= $order['username'] ?></p>
                <p><b>Ngày đặt:</b> <?= $order['created_at'] ?></p>

                <!-- TRẠNG THÁI -->
                <h3>🚚 Trạng thái đơn hàng</h3>

                <p>
                    <span class="status <?= $status ?>" style="font-size: 16px;">
                        <?= $status == 'pending' ? "Chờ xử lý" :
                            ($status == 'shipping' ? "Đang giao" :
                                ($status == 'success' ? "Hoàn thành" : "Đã hủy")) ?>
                    </span>
                </p>

                <!-- NÚT ĐỔI TRẠNG THÁI -->
                <div style="margin-top: 10px;">
                    <a class="status-btn <?= ($status == 'pending' ? 'active' : '') ?>"
                        href="orders_admin.php?id=<?= $order_id ?>&change_status=pending">Chờ xử lý</a>

                    <a class="status-btn <?= ($status == 'shipping' ? 'active' : '') ?>"
                        href="orders_admin.php?id=<?= $order_id ?>&change_status=shipping">Đang giao</a>

                    <a class="status-btn <?= ($status == 'success' ? 'active' : '') ?>"
                        href="orders_admin.php?id=<?= $order_id ?>&change_status=success">Hoàn thành</a>

                    <a class="status-btn <?= ($status == 'cancel' ? 'active' : '') ?>"
                        href="orders_admin.php?id=<?= $order_id ?>&change_status=cancel">Đã hủy</a>
                </div>

                <br>
                <hr><br>

                <!-- DANH SÁCH SẢN PHẨM -->
                <h3>🛒 Sản phẩm trong đơn</h3>

                <table>
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tạm tính</th>
                    </tr>

                    <?php
                    $total = 0;
                    while ($item = mysqli_fetch_assoc($items)):
                        $subtotal = $item['quantity'] * $item['price'];
                        $total += $subtotal;
                        ?>
                        <tr>
                            <td><img src="<?= $item['image'] ?>"></td>
                            <td><?= $item['name'] ?></td>
                            <td><?= number_format($item['price']) ?>₫</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($subtotal) ?>₫</td>
                        </tr>
                    <?php endwhile; ?>
                </table>

                <h3 style="margin-top: 20px; text-align:right;">
                    💰 <b>Tổng tiền: <?= number_format($total) ?>₫</b>
                </h3>

            </div>

        </main>

    </div>

</body>

</html>
<?php
session_start();
include "../config/config.php";

// ======================= THỐNG KÊ TỔNG QUAN =======================

// Tổng sản phẩm
$total_products = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM products")
)['total'];

// Tổng người dùng
$total_users = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
)['total'];

// Tổng số đơn hàng
$total_orders = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders")
)['total'];

// Tổng doanh thu tháng hiện tại (chỉ tính đơn SUCCESS)
$total_revenue = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT SUM(total_amount) AS revenue 
        FROM orders 
        WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
          AND YEAR(created_at) = YEAR(CURRENT_DATE())
          AND status = 'success'
    ")
)['revenue'] ?? 0;

// Thống kê số đơn theo trạng thái
$status_list = ["pending", "shipping", "success", "cancel"];
$stats = [];

foreach ($status_list as $st) {
    $sql = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='$st'");
    $stats[$st] = mysqli_fetch_assoc($sql)['total'];
}

// Lấy 5 đơn hàng mới nhất
$recent_orders = mysqli_query($conn, "
    SELECT * FROM orders ORDER BY created_at DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Trang quản trị</title>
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
                <li><a href="home_admin.php" class="active">
                        <i class="fa-solid fa-gauge"></i> Dashboard
                    </a></li>
                <li><a href="products.php">
                        <i class="fa-solid fa-box"></i> Sản phẩm
                    </a></li>
                <li><a href="orders_admin.php">
                        <i class="fa-solid fa-cart-shopping"></i> Đơn hàng
                    </a></li>
            </ul>

            <div class="bottom">
                <div><i class="fa-solid fa-user-shield"></i> Xin chào, Admin</div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">

            <div class="box">
                <h2>📊 Bảng điều khiển quản trị</h2>
                <p>Tổng quan nhanh hệ thống website bán hàng của bạn.</p>

                <!-- DASHBOARD CARDS -->
                <div class="dashboard-cards">

                    <div class="dashboard-card">
                        <i class="fa-solid fa-box"></i>
                        <div>
                            <div class="label">Tổng sản phẩm</div>
                            <div class="value"><?= $total_products ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-user"></i>
                        <div>
                            <div class="label">Người dùng</div>
                            <div class="value"><?= $total_users ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <div>
                            <div class="label">Tổng đơn hàng</div>
                            <div class="value"><?= $total_orders ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-coins"></i>
                        <div>
                            <div class="label">Doanh thu tháng</div>
                            <div class="value"><?= number_format($total_revenue) ?>₫</div>
                        </div>
                    </div>

                </div>

                <br><br>

                <h3>📦 Thống kê đơn hàng theo trạng thái</h3>
                <div class="dashboard-cards">

                    <div class="dashboard-card">
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <div class="label pending" style="padding: 5px;border-radius: 15px; color: #f5f1f1ff;">Chờ
                                xử lý</div>
                            <div class="value"><?= $stats['pending'] ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-truck"></i>
                        <div>
                            <div class="label shipping" style="padding: 5px;border-radius: 15px;color: #f5f1f1ff;">Đang
                                giao</div>
                            <div class="value"><?= $stats['shipping'] ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <div class="label success" style="padding: 5px;border-radius: 15px;color: #f5f1f1ff;">Hoàn
                                thành</div>
                            <div class="value"><?= $stats['success'] ?></div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <i class="fa-solid fa-ban"></i>
                        <div>
                            <div class="label cancel" style="padding: 5px;border-radius: 15px;color: #f5f1f1ff;">Đã hủy
                            </div>
                            <div class="value"><?= $stats['cancel'] ?></div>
                        </div>
                    </div>

                </div>

                <br><br>

                <!-- RECENT ORDERS -->
                <h3>📝 5 đơn hàng gần nhất</h3>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($recent_orders)) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['fullname'] ?></td>
                            <td><?= number_format($row['total_amount']) ?>₫</td>
                            <td><?= $row['created_at'] ?></td>
                            <td><span class="status <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                        </tr>
                    <?php } ?>

                </table>

            </div>

        </main>

    </div>
</body>

</html>
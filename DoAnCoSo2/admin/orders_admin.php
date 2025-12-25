<?php
session_start();
include "../config/config.php";

$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$date_from = $_GET['from'] ?? '';
$date_to = $_GET['to'] ?? '';
$username_filter = $_GET['username'] ?? '';

$sql = "
SELECT orders.*, 
       (SELECT COUNT(*) FROM order_items WHERE order_items.order_id = orders.id) AS total_items
FROM orders
WHERE 1
";

if ($status_filter != "")
    $sql .= " AND status = '$status_filter' ";
if ($search != "")
    $sql .= " AND (fullname LIKE '%$search%' OR phone LIKE '%$search%' OR address LIKE '%$search%') ";
if ($username_filter != "")
    $sql .= " AND username LIKE '%$username_filter%' ";
if ($date_from != "")
    $sql .= " AND DATE(created_at) >= '$date_from' ";
if ($date_to != "")
    $sql .= " AND DATE(created_at) <= '$date_to' ";

$sql .= " ORDER BY created_at DESC ";
$result = mysqli_query($conn, $sql);

/* =====================
   ĐỔI TRẠNG THÁI 
   ===================== */
if (isset($_GET['change_status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $new = $_GET['change_status'];
    mysqli_query($conn, "UPDATE orders SET status='$new' WHERE id=$id");
    header("Location: orders_admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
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
                <li><a href="home_admin.php">
                        <i class="fa-solid fa-gauge"></i> Dashboard
                    </a></li>

                <li><a href="products.php">
                        <i class="fa-solid fa-box"></i> Sản phẩm
                    </a></li>

                <li><a href="orders_admin.php" class="active">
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
                <h2>📦 Quản lý đơn hàng</h2>

                <!-- FILTER BAR -->
                <form class="filter-one-line" method="GET">

                    <input type="text" name="search" placeholder="Tìm tên, SĐT, địa chỉ..." value="<?= $search ?>">

                    <input type="text" name="username" placeholder="Username..." value="<?= $username_filter ?>">

                    <select name="status">
                        <option value="">Trạng thái</option>
                        <option value="pending" <?= ($status_filter == "pending" ? "selected" : "") ?>>Chờ xử lý</option>
                        <option value="shipping" <?= ($status_filter == "shipping" ? "selected" : "") ?>>Đang giao</option>
                        <option value="success" <?= ($status_filter == "success" ? "selected" : "") ?>>Hoàn thành</option>
                        <option value="cancel" <?= ($status_filter == "cancel" ? "selected" : "") ?>>Đã hủy</option>
                    </select>

                    <input type="date" name="from" value="<?= $date_from ?>">
                    <input type="date" name="to" value="<?= $date_to ?>">

                    <button class="btn btn-primary" type="submit" style="margin-bottom: 15px;">Lọc</button>
                </form>

                <!-- TABLE -->
                <table>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Họ tên</th>
                        <th>SĐT</th>
                        <th>Tổng tiền</th>
                        <th>Số SP</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                        $id = $row['id'];
                        $status = $row['status'];
                        ?>

                        <tr class="order-row" onclick="location.href='order_detail_admin.php?id=<?= $id ?>'">
                            <td>#<?= $id ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['fullname'] ?></td>
                            <td><?= $row['phone'] ?></td>
                            <td><?= number_format($row['total_amount']) ?>₫</td>
                            <td><?= $row['total_items'] ?></td>
                            <td><?= $row['created_at'] ?></td>

                            <td>
                                <span class="status <?= $status ?>">
                                    <?= $status == 'pending' ? "Chờ xử lý" :
                                        ($status == 'shipping' ? "Đang giao" :
                                            ($status == 'success' ? "Hoàn thành" : "Đã hủy")) ?>
                                </span>
                            </td>

                            <td onclick="event.stopPropagation();">
                                <a class="status-btn <?= ($status == 'pending' ? 'active' : '') ?>"
                                    href="orders_admin.php?id=<?= $id ?>&change_status=pending">Chờ xử lý</a>

                                <a class="status-btn <?= ($status == 'shipping' ? 'active' : '') ?>"
                                    href="orders_admin.php?id=<?= $id ?>&change_status=shipping">Đang giao</a>

                                <a class="status-btn <?= ($status == 'success' ? 'active' : '') ?>"
                                    href="orders_admin.php?id=<?= $id ?>&change_status=success">Hoàn thành</a>

                                <a class="status-btn <?= ($status == 'cancel' ? 'active' : '') ?>"
                                    href="orders_admin.php?id=<?= $id ?>&change_status=cancel">Đã hủy</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>

        </main>
    </div>

</body>

</html>
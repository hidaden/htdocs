<?php
session_start();
include "../config/config.php";

// Số sản phẩm mỗi trang
$limit = 10;

// Lấy trang hiện tại
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

// Tính offset
$offset = ($page - 1) * $limit;

// Tổng sản phẩm
$total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];

$total_pages = ceil($total_products / $limit);

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM products ORDER BY id ASC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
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
                <li><a href="products.php" class="active">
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
                <h2>📦 Quản lý sản phẩm</h2>

                <a href="product_add.php" class="btn btn-success" style="margin-bottom: 20px;">
                    <i class="fa fa-plus"></i> Thêm sản phẩm
                </a>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá bán</th>
                        <th>Giá cũ</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><img src="<?= $row['image'] ?>"></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= number_format($row['price']) ?>₫</td>
                            <td><?= number_format($row['old_price']) ?>₫</td>
                            <td><?= $row['category'] ?></td>
                            <td>
                                <a class="btn btn-warning" href="product_edit.php?id=<?= $row['id'] ?>">
                                    Sửa
                                </a>
                                <a class="btn btn-danger" href="product_delete.php?id=<?= $row['id'] ?>"
                                    onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    Xóa
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>

                <!-- PHÂN TRANG -->
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>">&laquo; Trước</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a class="<?= ($i == $page ? 'active' : '') ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?>">Sau &raquo;</a>
                    <?php endif; ?>
                </div>
            </div>
        </main>

    </div>
</body>

</html>
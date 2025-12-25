<?php
session_start();
include "../config/config.php";

if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $category = $_POST['category'];
    $image = $_POST['image'];

    $sql = "INSERT INTO products(name, price, old_price, category, image)
            VALUES('$name', '$price', '$old_price', '$category', '$image')";
    mysqli_query($conn, $sql);

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="stylee_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
                <li><a href="products.php" class="active"><i class="fa-solid fa-box"></i> Sản phẩm</a></li>
                <li><a href="orders_admin.php"><i class="fa-solid fa-cart-shopping"></i> Đơn hàng</a></li>
            </ul>

            <div class="bottom">
                <i class="fa-solid fa-user-shield"></i> Xin chào, Admin
            </div>
        </aside>

        <!-- MAIN -->
        <main class="admin-main">

            <div class="box" style="max-width:650px;">
                <h2>🟢 Thêm sản phẩm</h2>

                <form method="POST">

                    <input type="text" name="name" placeholder="Tên sản phẩm" required>
                    <input type="number" name="price" placeholder="Giá bán" required>
                    <input type="number" name="old_price" placeholder="Giá cũ">
                    <input type="text" name="category" placeholder="Danh mục">
                    <input type="text" name="image" placeholder="Link ảnh">

                    <button type="submit" class="btn btn-success">Thêm sản phẩm</button>
                </form>

                <br>
                <a href="products.php" class="btn btn-primary">← Quay lại danh sách</a>
            </div>

        </main>

    </div>

</body>

</html>
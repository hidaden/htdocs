<?php
session_start();
include "../config/config.php";

if (!isset($_GET['id']))
    die("Không có ID!");

$id = intval($_GET['id']);
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if (!$product) {
    die("Sản phẩm không tồn tại!");
}

if ($_POST) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $category = $_POST['category'];
    $image = $_POST['image'];

    mysqli_query($conn, "
        UPDATE products SET 
            name='$name',
            price='$price',
            old_price='$old_price',
            category='$category',
            image='$image'
        WHERE id=$id
    ");

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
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
                <h2>✏️ Sửa sản phẩm</h2>

                <form method="POST">

                    <input type="text" name="name" value="<?= $product['name'] ?>" required>
                    <input type="number" name="price" value="<?= $product['price'] ?>" required>
                    <input type="number" name="old_price" value="<?= $product['old_price'] ?>">
                    <input type="text" name="category" value="<?= $product['category'] ?>">
                    <input type="text" name="image" value="<?= $product['image'] ?>">

                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                </form>

                <br>
                <a href="products.php" class="btn btn-primary">← Quay lại danh sách</a>
            </div>

        </main>

    </div>

</body>

</html>
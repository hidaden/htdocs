<!DOCTYPE html>
<html>

<head>
    <title> Bán thiết bị điện tử </title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="stylee.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto&display=swap">

</head>

<body>
    <?php
    include "../config/config.php";
    include "../app/Views/header.php";
    ?>

    <!-- -----------------Slider------ -->
    <section class="slider">
        <div class="container">
            <div class="slider-content">
                <div class="slider-content-left">
                    <div class="slider-content-left-top-container">
                        <div class="slider-content-left-top">
                            <a href=""><img src="https://cdn.tgdd.vn/2024/04/banner/ip13-1200-300-1200x300.png"></a>
                            <a href=""><img src="https://cdn.tgdd.vn/2024/04/banner/Xa-kho-1200-300-1200x300.png"></a>
                            <a href=""><img
                                    src="https://cdn.tgdd.vn/2024/03/banner/DT2G-Web-1200-300-1200x300-1.png"></a>
                            <a href=""><img src="https://cdn.tgdd.vn/2024/04/banner/DTCC-1200-300-1200x300.png"></a>
                        </div>
                        <div class="slider-content-left-top-btn">
                            <i class="fa-solid fa-chevron-left"></i>
                            <i class="fa-solid fa-chevron-right"></i>
                        </div>
                    </div>
                    <div class="slider-content-left-bottom">
                        <!-- <div class="point_10px"></div>
                        <div class="point_10px"></div>
                        <div class="point_10px"></div>
                        <div class="point_10px"></div>
                        <div class="point_10px"></div> -->
                    </div>
                </div>
                <div class="slider-content-right">
                    <a href=""> <img src="https://cdn.tgdd.vn/2024/03/banner/sticky-m54-390x97.png" alt=""
                            style="margin-bottom: 5px;"></a>
                    <a href=""> <img src="https://cdn.tgdd.vn/2024/04/banner/sticky-a58-390x97.png" alt=""></a>
                </div>
            </div>
        </div>
    </section>
    <!-- ----------------------------------slider-product-----------------------------  -->

    <section class="slider-product-one">
        <div class="container">
            <div class="slider-product-one-content">
                <div class="slider-product-one-content-title">
                    <h2 style="margin-left: 10px;">Săn Sale Online Mỗi Ngày</h2>
                </div>
                <div class="slider-product-one-content-items-container">
                    <div class="items-container">

                        <?php
                        include __DIR__ . "/../config/config.php";
                        $sql = "SELECT * FROM products WHERE category = 'Tablet' LIMIT 15";

                        $result = mysqli_query($conn, $sql);

                        $index = 0;
                        while ($row = mysqli_fetch_assoc($result)) {

                            // Nếu bắt đầu slide mới (0, 5, 10...)
                            if ($index % 5 == 0) {
                                echo '<div class="slider-product-one-content-items">';
                            }
                            ?>

                            <div class="slider-product-one-content-item" data-id="<?= $row['id'] ?>">
                                <a href="productDetail.php?id=<?= $row['id'] ?>"
                                    style="text-decoration:none;color:black;"><img src="<?= $row['image'] ?>">
                                    <div class="slider-product-one-content-item-text">
                                        <li><?= $row['name'] ?></li>
                                        <li><i class="fa-solid fa-coins"></i>Online giá rẻ quá</li>
                                        <li>
                                            <s><?= number_format($row['old_price']) ?></s><sup><u>đ</u></sup>
                                            -<?= $row['discount'] ?>%
                                        </li>
                                        <li><span><?= number_format($row['price']) ?></span><sup><u>đ</u></sup></li>
                                        <li>
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fa-solid fa-star"
                                                    style="color:<?= $i <= $row['rating'] ? 'orange' : '#ccc' ?>"></i>
                                            <?php endfor; ?>
                                        </li>
                                    </div>
                                </a>
                                <button class="BtnGioHang"><i class="fa-solid fa-cart-shopping"
                                        style="margin-right: 6px;"></i>Thêm Vào Giỏ Hàng</button>

                            </div>

                            <?php
                            $index++;

                            // Kết thúc 1 slide
                            if ($index % 5 == 0) {
                                echo '</div>';
                            }
                        }

                        if ($index % 5 != 0)
                            echo '</div>'; // đóng slide cuối
                        ?>

                    </div>

                    <div class="slider-product-one-content-items-btn">
                        <i class="fa-solid fa-chevron-left fa-chevron-left-2"></i>
                        <i class="fa-solid fa-chevron-right fa-chevron-right-2"></i>
                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- -----------------------------Danh Muc Noi Bat-------------------------------------------------- -->
    <section class="DanhMucNoiBat">
        <div class="container">
            <div class="DanhMucNoiBat-content">
                <div class="DanhMucNoiBat-tittle">
                    <h2>DANH MỤC NỔI BẬT</h2>
                </div>
                <div class="DanhMucNoiBat-items">
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/64x64-128x128.png">
                        <p>Điện thoại</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/Laptop-129x129.png">
                        <p>Laptop</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/tablet-128x129-2.png">
                        <p>Tablet</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/icon-moi-128x129.png">
                        <p>Smart watch</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/Tainghe-128x129.png">
                        <p>Tai nghe</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/icon-camera-128x129.png">
                        <p>Camera</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/chuot-128x129.png">
                        <p>Chuột máy tính</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/Loa-128x128.png">
                        <p>Loa</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/ban-phim-128x129.png">
                        <p>Bàn phím</p>
                    </div>
                    <div class="DanhMucNoiBat-item">
                        <img
                            src="https://img.tgdd.vn/imgt/f_webp,fit_outside,quality_100/https://cdn.tgdd.vn//content/64x64--2--128x128.png">
                        <p>Màn hình máy tính</p>
                    </div>
                </div>

            </div>
        </div>

    </section>
    <!-- ----------------------------------Dich Vu Tien Ich-------------------------------- -->
    <section class="DichVuTienIch">
        <div class="container">
            <div class="DichVuTienIch-content">
                <div class="DichVuTienIch-tittle">
                    <h2>DỊCH VỤ TIỆN ÍCH</h2>
                </div>
                <div class="DichVuTienIch-items">
                    <div class="DichVuTienIch-item">
                        <p><i class="fa-solid fa-mobile-screen-button"></i> Mua Mã Thẻ Cào</p>
                        <p style="margin-left: 36px;width: 80%;"><span style="color: red;">Giảm 2%</span> cho thẻ mệnh
                            giá thẻ từ 100.000đ</p>
                    </div>
                    <div class="DichVuTienIch-item">
                        <p><i class="fa-solid fa-bolt"></i> Dịch Vụ Đóng Tiền</p>
                        <p style="margin-left: 36px;width: 80%;">Điên, Nước, Trả Góp,Internet, Cước Điện thoại trả sau
                        </p>
                    </div>
                    <div class="DichVuTienIch-item">
                        <p><i class="fa-solid fa-gamepad"></i> Mua Thẻ Game</p>
                        <p style="margin-left: 44px;width: 80%;">Giảm sốc 2% cho các thẻ game mệnh giá từ 100.000đ</p>
                    </div>
                    <div class="DichVuTienIch-item">
                        <p><i class="fa-solid fa-building"></i> Office bản quyền</p>
                        <p style="margin-left: 36px;width: 80%;">Mua Microsoft Office bản quyền giá rẻ</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ----------------------------------------Product Gallery----------------------------- -->
    <section class="product-gallery-one">
        <div class="container">
            <div class="product-gallery-one-content">
                <div class="product-gallery-one-content-tittle">
                    <h2>GỢI Ý HÔM NAY</h2>
                </div>

                <div class="product-gallery-one-content-items">
                    <?php $sql2 = "SELECT * FROM products WHERE category = 'Điện thoại' LIMIT 70";
                    $result2 = mysqli_query($conn, $sql2);

                    while ($row = mysqli_fetch_assoc($result2)) { ?>

                        <div class="product-gallery-one-content-item" data-id="<?= $row['id'] ?>">
                            <a href="productDetail.php?id=<?= $row['id'] ?>" style="text-decoration:none;color:black;">
                                <img src="<?= $row['image'] ?>">
                                <div class="product-gallery-one-content-item-text">
                                    <li><?= $row['name'] ?></li>
                                    <li><i class="fa-solid fa-coins"></i>Online giá rẻ quá</li>
                                    <li>
                                        <s><?= number_format($row['old_price']) ?></s><sup><u>đ</u></sup>
                                        -<?= $row['discount'] ?>%
                                    </li>
                                    <li><span><?= number_format($row['price']) ?></span><sup><u>đ</u></sup></li>
                                    <li>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa-solid fa-star"
                                                style="color:<?= $i <= $row['rating'] ? 'orange' : '#ccc' ?>"></i>
                                        <?php endfor; ?>
                                    </li>
                                </div>
                            </a>
                            <button class="BtnGioHang">
                                <i class="fa-solid fa-cart-shopping" style="margin-right: 6px;"></i>
                                Thêm Vào Giỏ Hàng
                            </button>
                        </div>

                    <?php } ?>
                </div>
            </div>

        </div>
    </section>
    <!-- -----------------------------------------------Laptop Noi Bat------------------------------------ -->
    <section class="laptopNoiBat">
        <div class="container">
            <div class="laptopNoiBat-content">
                <div class="laptopNoiBat-content-tittle">
                    <h2>Laptop</h2>
                </div>

                <div class="laptopNoiBat-content-items">
                    <?php
                    $sql3 = "SELECT * FROM products WHERE category = 'Laptop' LIMIT 70";
                    $result3 = mysqli_query($conn, $sql3);

                    while ($row = mysqli_fetch_assoc($result3)) { ?>

                        <div class="laptopNoiBat-content-item" data-id="<?= $row['id'] ?>">
                            <a href="productDetail.php?id=<?= $row['id'] ?>" style="text-decoration:none;color:black;">
                                <img src="<?= $row['image'] ?>">
                                <div class="laptopNoiBat-content-item-text">
                                    <li><?= $row['name'] ?></li>
                                    <li><i class="fa-solid fa-coins"></i>Online giá rẻ quá</li>
                                    <li>
                                        <s><?= number_format($row['old_price']) ?></s><sup><u>đ</u></sup>
                                        -<?= $row['discount'] ?>%
                                    </li>
                                    <li><span><?= number_format($row['price']) ?></span><sup><u>đ</u></sup></li>
                                    <li>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa-solid fa-star"
                                                style="color:<?= $i <= $row['rating'] ? 'orange' : '#ccc' ?>"></i>
                                        <?php endfor; ?>
                                    </li>
                                </div>
                            </a>
                            <button class="BtnGioHang"><i class="fa-solid fa-cart-shopping"
                                    style="margin-right: 6px;"></i>Thêm Vào Giỏ Hàng</button>

                        </div>

                    <?php } ?>
                </div>

            </div>
        </div>
    </section>

    <!-- ---------------------------------Cart-------------------------------------------- -->
    <section class="cart">

        <div style="border-bottom: 1px solid #ddd;margin: 5px 0;"> <i class="fa-solid fa-xmark"
                style="cursor: pointer; font-size: 25px;position: absolute; left: 7px;padding: 0px 5px; "></i>
            <h2>Giỏ Hàng</h2>
        </div>
        <form action="">
            <table>
                <thead>
                    <tr>
                        <th>Sản Phẩm</th>
                        <th>Giá</th>
                        <th>SL</th>
                        <th>Chọn</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- <tr>
                        <td style="display: flex;align-items: center;"><img
                                src="https://cdn.tgdd.vn/Products/Images/42/305658/iphone-15-pro-max-blue-thumbnew-600x600.jpg"
                                style="width: 70px;">Iphone </td>
                        <td>
                            <p>29.390.000<sup><u>đ</u></sup></p>
                        </td>
                        <td><input type="number" value="1" min="1" style="width: 30px;outline: none;"></td>
                        <td style="cursor: pointer;">Xóa</td>
                    </tr> -->
                </tbody>
            </table>
            <div style="text-align: right;" class="price-total">
                <p><b>Tổng tiền:<span>0</span> <sup><u>đ</u></sup></b></p>
            </div>
            <button class="btnMua"><span>Mua Hàng</span></button>
        </form>
    </section>
    <div style="background-color: white; padding: 12px;margin: 12px 0;">
        <p style=" font-family: 'Roboto', sans-serif;font-size: 17px;"><i class="fa-solid fa-phone"
                style="margin-right: 6px;"></i>Hỗ Trợ / Mua Hàng: <span style="color: red;">0906578682</span></p>
    </div>
    <div class="infor" style="background-color: white; padding: 12px;margin: 12px 0;">
        <div class="HTCH">
            <h3 style="font-size: 20px;margin-top: 5px;">Hệ Thống Cửa Hàng</h3>
            <p style="margin-top: 5px; margin-bottom: 5px;">
                <b>Chi Nhánh Hồ Chí Minh</b>
            </p>
            <span> <i class="fa-solid fa-location-dot"></i> Quận 1 - 160 Nguyễn Cư Trinh, Phường Nguyễn Cư Trinh</span>
            <p style="margin-top: 5px;"><i class="fa-solid fa-location-dot"></i> Quận 10 - 561 Sư Vạn Hạnh, Phường 13.
            </p>
            <p style="margin-top: 5px;"><i class="fa-solid fa-location-dot"></i> Quận 1 - The New Playground 26 Lý Tự
                Trọng, Phường Bến Nghé.</p>
            <p style="margin-top: 5px;"> <i class="fa-solid fa-location-dot"></i> Quận Gò Vấp - 326 Quang Trung, Phường
                10.</p>
            <i class="fa-solid fa-envelope" style="margin-top: 5px;"></i> huynh.23ns@vku.udn.vn


        </div>
        <div class="MXH" style="position: relative;right: 600px;">
            <h3 style="font-size: 20px">Mạng Xã Hội</h3>
            <div style="margin-top: 7px;">
                <i class="fa-brands fa-facebook" style="font-size: 30px;margin: 0 6px 0 0;"></i>
                <i class="fa-brands fa-instagram" style="font-size: 33px;margin: 0 6px 0 0;"></i>
                <i class="fa-brands fa-youtube" style="font-size: 35px;margin: 0 6px 0 0;"></i>
            </div>
        </div>

    </div>


    <script src="assets/js/script.js"></script>
    <script src="assets/js/cart_home.js"></script>
</body>

</html>
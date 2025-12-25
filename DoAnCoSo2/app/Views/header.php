<link rel="stylesheet" href="../public/assets/css/stylee.css">
<script src="../public/assets/js/script.js" defer></script>
<!-- header -->
<nav>
    <div class="container">
        <ul>
            <li><a href="/DoAnCoSo2/public/index.php"><img style="width:150px;height:50px;" src="../public/assets/img/Logo.jpg"></a></li>

            <li id="adress-form" style="cursor: pointer;">
                <a>Đà Nẵng<i class="fa-solid fa-sort-down"></i></a>
            </li>

            <li>
                <input type="text" placeholder="Bạn tìm gì...." style="padding-left: 6px;">
                <i class="fa-solid fa-magnifying-glass"></i>
            </li>

            <li><button class="carttt" onclick="window.location.href='cart.php'">
                    <i class="fa-solid fa-cart-shopping"></i>Giỏ hàng
                </button>
            </li>

           <li><a href="../public/my_orders.php">Lịch sử đơn hàng</a></li>
            <li><a href="">24h công nghệ</a></li>
            <li><a href="">Hỏi đáp</a></li>

            <?php if (isset($_SESSION['username'])): ?>
                <li style="color: blue; font-weight: bold;">
                    Xin chào, <?= $_SESSION['username'] ?>
                </li>
                <li><a href="logout.php">Đăng xuất</a></li>
            <?php else: ?>
                <li><a href="index_dangnhap.php">Đăng nhập</a></li>
            <?php endif; ?>
        </ul>

        <!-- Form khi click vào địa điểm -->
        <div class="adress-form">
            <div class="adress-form-content">
                <h2>Chọn địa chỉ nhận hàng <span id="adress-close">x Đóng</span></h2>

                <form>
                    <p>Chọn đầy đủ địa chỉ nhận hàng để biết chính xác thời gian giao</p>

                    <select>
                        <option>--Chọn địa điểm</option>
                        <option>Đà Nẵng</option>
                    </select>
                    <select>
                        <option>--Chọn Quận/Huyện</option>
                        <option>Đà Nẵng</option>
                    </select>
                    <select>
                        <option>--Chọn Phường/Xã</option>
                        <option>Đà Nẵng</option>
                    </select>

                    <input type="text" placeholder="Số nhà, tên đường (Không bắt buộc)">
                    <button style="color: black;">Xác Nhận</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Menu-bar -->
<section class="menu-bar">
    <div class="container">
        <div class="menu-bar-content">
            <ul>
                <li><a href=""><i class="fa-solid fa-mobile-screen-button"></i>Điện thoại</a></li>
                <li><a href=""><i class="fa-solid fa-laptop"></i>Laptop</a></li>
                <li><a href=""><i class="fa-solid fa-tablet-screen-button"></i>Tablet</a></li>
                <li>
                    <a href="">
                        <i class="fa-solid fa-headphones"></i>Phụ kiện
                        <i class="fa-solid fa-sort-down" style="bottom:2px; left:4px; position:relative;"></i>
                    </a>

                    <div class="submenu">
                        <ul>
                            <li><a href="">Sạc dự phòng</a></li>
                            <li><a href="">Tai nghe</a></li>
                            <li><a href="">Loa</a></li>
                            <li><a href="">Chuột</a></li>
                            <li><a href="">Bàn phím</a></li>
                            <li><a href="">Camera</a></li>
                            <li><a href="">Máy chiếu</a></li>
                            <li><a href="">Tay cầm chơi game</a></li>
                        </ul>
                    </div>
                </li>

                <li><a href=""><i class="fa-solid fa-stopwatch"></i>Smartwatch</a></li>
                <li><a href=""><i class="fa-solid fa-stopwatch"></i>Đồng hồ</a></li>
                <li><a href=""><i class="fa-solid fa-desktop"></i>PC</a></li>
                <li><a href="">Sim, thẻ cào</a></li>

                <li>
                    <a href="">Dịch vụ tiện ích
                        <i class="fa-solid fa-sort-down" style="bottom:2px; left:4px; position:relative;"></i>
                    </a>
                    <div class="submenu">
                        <ul>
                            <li><a href="">Mua thẻ cào</a></li>
                            <li><a href="">Đóng tiền</a></li>
                            <li><a href="">Mua thẻ game</a></li>
                            <li><a href="">Office bản quyền</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>
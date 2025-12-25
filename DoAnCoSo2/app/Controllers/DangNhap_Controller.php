<?php
include __DIR__ . "/../../config/config.php";
session_start();

if (isset($_POST['action']) && $_POST['action'] === "dangnhap") {

    $username = trim($_POST['taikhoan'] ?? "");
    $pass     = trim($_POST['matkhau'] ?? "");

    // ✅ ADMIN LOGIN (hard-code theo yêu cầu)
    if ($username === "admin" && $pass === "123") {
        $_SESSION['username'] = "admin";
        $_SESSION['role'] = "admin";

        header("Location: ../../admin/products.php"); // trang admin
        exit();
    }

    // ===== USER LOGIN (theo DB + password_hash) =====
    // Chống SQL injection tối thiểu
    $usernameEsc = mysqli_real_escape_string($conn, $username);

    $sql = "SELECT * FROM users WHERE username='$usernameEsc' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        header("Location: ../../public/index_dangnhap.php?error=1");
        exit();
    }

    $row = mysqli_fetch_assoc($result);

    if (password_verify($pass, $row['password'])) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "user";

        header("Location: ../../public/index.php");
        exit();
    } else {
        header("Location: ../../public/index_dangnhap.php?error=1");
        exit();
    }
}
?>

<?php
include __DIR__ . "/../../config/config.php";
session_start();

if ($_POST['action'] == "dangki") {

    $username = $_POST['taikhoan'];
    $pass = $_POST['matkhau'];
    $repass = $_POST['nhaplai_matkhau'];

    if ($pass !== $repass) {
        header("Location: ../../public/index_dangki.php?error=1");
        exit();
    }

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../../public/index_dangki.php?error=2");
        exit();
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(username, password) VALUES('$username', '$hash')";
    mysqli_query($conn, $sql);

    $_SESSION['username'] = $username;

    header("Location: ../../public/index.php");
}
?>
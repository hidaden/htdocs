<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action']; // Lấy giá trị của action từ form
    if ($action == "add") {
        $magv = isset($_POST['magv']) ? $_POST['magv'] : "";
        $hoten = isset($_POST['hoten']) ? $_POST['hoten'] : "";
        $hinhanh = isset($_POST['hinhanh']) ? $_POST['hinhanh'] : "";
        $tongsl = isset($_POST['tongsl']) ? $_POST['tongsl'] : "";

        echo "$magv--$hoten--$hinhanh--$tongsl";
    } elseif ($action == "view") {
        echo "anhon:''3";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký người dùng</title>
  
</head>

<body>
    <h2>Biểu mẫu Đăng ký</h2>
    <form action="model.php" method="POST">
        <label for="magv">Mã giáo viên:</label>
        <input type="text" id="magv" name="magv">

        <label for="hoten">Họ tên:</label>
        <input type="text" id="hoten" name="hoten">

        <label for="hinhanh">Hình ảnh:</label>
        <input type="text" id="hinhanh" name="hinhanh">

        <label for="tongsl">Tổng số lớp:</label>
        <input type="text" id="tongsl" name="tongsl">

        <button type="submit" name="action" value="add">Thêm giảng viên</button>
        <button type="submit" name="action" value="view">Hiển thị danh sách</button>
    </form>
</body>

</html>

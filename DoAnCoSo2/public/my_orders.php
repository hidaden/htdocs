<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['username'])) {
    die("Bạn cần đăng nhập để xem đơn hàng!");
}

$username = $_SESSION['username'];

// Chỉ lấy đơn hàng, không JOIN sản phẩm
$sql = "SELECT * FROM orders WHERE username = '$username' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đơn hàng của bạn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
            font-family: "Inter", sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .orders-container {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        }

        h2 {
            font-size: 26px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #1a1a1a;
        }

        /* --- Table Styling --- */
        .table-responsive {
            overflow-x: auto; /* Cho phép cuộn ngang trên mobile */
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px; /* Khoảng cách giữa các dòng */
            min-width: 800px;
        }

        th {
            background: #f8f9fa;
            padding: 16px;
            font-size: 14px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
            border: none;
        }
        
        /* Bo tròn góc header đầu và cuối */
        th:first-child { border-radius: 8px 0 0 8px; }
        th:last-child { border-radius: 0 8px 8px 0; }

        td {
            padding: 16px;
            background: #fff;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
            font-size: 15px;
            vertical-align: middle;
            text-align: center;
        }
        
        /* Bo tròn 2 đầu của dòng dữ liệu */
        td:first-child { border-left: 1px solid #eee; border-radius: 8px 0 0 8px; font-weight: 600; color: #555; }
        td:last-child { border-right: 1px solid #eee; border-radius: 0 8px 8px 0; }

        tr:hover td {
            background-color: #fcfcfc;
            border-color: #ddd;
        }

        /* --- Buttons Styling --- */
        .action-box {
            display: flex;
            gap: 8px;
            justify-content: center;
            align-items: center;
        }

        .btn {
            padding: 8px 16px; /* Tăng padding ngang một chút cho đẹp */
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
            white-space: nowrap; /* Chữ luôn nằm trên 1 dòng */
            display: inline-block;
        }

        .btn-detail {
            background: #e7f1ff;
            color: #007bff;
        }
        .btn-detail:hover {
            background: #007bff;
            color: white;
        }

        .btn-cancel {
            background: #ffebe6;
            color: #ff3b30;
        }
        .btn-cancel:hover {
            background: #ff3b30;
            color: white;
        }

        /* --- Status Styling --- */
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            white-space: nowrap;
            display: inline-block;
        }

        .pending { background: #fff8e1; color: #f57f17; }
        .shipping { background: #e3f2fd; color: #1976d2; }
        .success { background: #e8f5e9; color: #2e7d32; }
        .cancel  { background: #ffebee; color: #c62828; }
        
        .price {
            font-weight: 600;
            color: #d63384;
        }
    </style>

</head>

<body>

    <?php include "../app/Views/header.php"; ?>

    <div class="orders-container">

        <h2><i class="fa-solid fa-receipt"></i> Lịch sử đơn hàng</h2>

        <?php if (isset($_GET['cancel']) && $_GET['cancel'] == 'success'): ?>
            <div style="padding:15px; background:#d4f8d4; border-radius:8px; color:#087f23; margin-bottom:20px; text-align:center; font-weight:500;">
                <i class="fa-solid fa-check-circle"></i> Hủy đơn hàng thành công!
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Thanh toán</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            
                            <td style="white-space: nowrap;">
                                <?= date("d/m/Y", strtotime($row['created_at'])) ?>
                                <br>
                                <small style="color:#888"><?= date("H:i", strtotime($row['created_at'])) ?></small>
                            </td>
                            
                            <td class="price"><?= number_format($row['total_amount']) ?>₫</td>
                            
                            <td>
                                <span style="font-size:13px; color:#666; background:#eee; padding:4px 8px; border-radius:4px;">
                                    <?= $row['payment_method'] ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                $status = $row['status'] ?? 'pending';
                                $statusMap = [
                                    'pending' => ['class' => 'pending', 'text' => 'Chờ xử lý'],
                                    'shipping' => ['class' => 'shipping', 'text' => 'Đang giao'],
                                    'success' => ['class' => 'success', 'text' => 'Hoàn thành'],
                                    'cancel' => ['class' => 'cancel', 'text' => 'Đã hủy']
                                ];
                                $stInfo = $statusMap[$status] ?? $statusMap['pending'];
                                ?>
                                <span class="status <?= $stInfo['class'] ?>"><?= $stInfo['text'] ?></span>
                            </td>

                            <td>
                                <div class="action-box">
                                    <a class="btn btn-detail" href="order_detail.php?id=<?= $row['id'] ?>">
                                        Xem chi tiết
                                    </a>

                                    <?php if ($status === "pending"): ?>
                                        <a class="btn btn-cancel" href="cancel_order.php?id=<?= $row['id'] ?>"
                                           onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                            Hủy
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
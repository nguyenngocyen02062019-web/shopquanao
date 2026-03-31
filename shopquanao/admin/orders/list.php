<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">← Quay lại Dashboard</a>
        <span class="navbar-text">Quản lý Đơn hàng</span>
    </div>
</nav>

<div class="container mt-4">
    <h2>Quản lý Đơn hàng</h2>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM orders ORDER BY ngay_dat DESC");
        while($row = $result->fetch_assoc()):
            $status_class = '';
            switch($row['trang_thai']) {
                case 'cho_xac_nhan': $status_class = 'bg-warning'; break;
                case 'da_xac_nhan':  $status_class = 'bg-info'; break;
                case 'dang_giao':    $status_class = 'bg-primary'; break;
                case 'da_giao':      $status_class = 'bg-success'; break;
                case 'huy':          $status_class = 'bg-danger'; break;
            }
        ?>
            <tr>
                <td>#ORD<?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['ngay_dat'])) ?></td>
                <td class="fw-bold"><?= number_format($row['tong_tien']) ?> VNĐ</td>
                <td>
                    <span class="badge <?= $status_class ?>"><?= str_replace('_', ' ', $row['trang_thai']) ?></span>
                </td>
                <td>
                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Chi tiết</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
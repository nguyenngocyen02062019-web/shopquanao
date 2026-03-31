<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = $conn->query("SELECT * FROM orders WHERE id = $id")->fetch_assoc();
if (!$order) {
    echo "Đơn hàng không tồn tại!";
    exit();
}

$details = $conn->query("SELECT od.*, p.ten_san_pham 
                         FROM order_details od 
                         JOIN products p ON od.product_id = p.id 
                         WHERE od.order_id = $id");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng #<?= $id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Chi tiết đơn hàng #ORD<?= str_pad($id, 6, '0', STR_PAD_LEFT) ?></h2>
    
    <div class="row">
        <div class="col-md-8">
            <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['ngay_dat'])) ?></p>
            
            <form method="POST" action="update_status.php">
                <input type="hidden" name="order_id" value="<?= $id ?>">
                <div class="mb-3">
                    <label><strong>Trạng thái đơn hàng:</strong></label>
                    <select name="trang_thai" class="form-select w-50">
                        <option value="cho_xac_nhan" <?= $order['trang_thai']=='cho_xac_nhan'?'selected':'' ?>>Chờ xác nhận</option>
                        <option value="da_xac_nhan" <?= $order['trang_thai']=='da_xac_nhan'?'selected':'' ?>>Đã xác nhận</option>
                        <option value="dang_giao" <?= $order['trang_thai']=='dang_giao'?'selected':'' ?>>Đang giao</option>
                        <option value="da_giao" <?= $order['trang_thai']=='da_giao'?'selected':'' ?>>Đã giao</option>
                        <option value="huy" <?= $order['trang_thai']=='huy'?'selected':'' ?>>Hủy đơn</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật trạng thái</button>
            </form>
        </div>
    </div>

    <h4 class="mt-4">Danh sách sản phẩm</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
        <?php while($item = $details->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($item['ten_san_pham']) ?></td>
                <td><?= $item['so_luong'] ?></td>
                <td><?= number_format($item['gia']) ?> VNĐ</td>
                <td><?= number_format($item['gia'] * $item['so_luong']) ?> VNĐ</td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="alert alert-info fs-5">
        <strong>Tổng tiền: <?= number_format($order['tong_tien']) ?> VNĐ</strong>
    </div>

    <a href="list.php" class="btn btn-secondary">← Quay lại danh sách</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
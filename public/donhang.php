<?php 
session_start();
include '../includes/config.php'; 
include '../includes/header.php'; 

if (!isset($_SESSION['user'])) {
    header("Location: dangnhap.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

$result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY ngay_dat DESC");
?>

<h2 class="mb-4">Đơn hàng của tôi</h2>

<?php if ($result->num_rows == 0): ?>
    <div class="alert alert-info">
        <h5>Bạn chưa có đơn hàng nào.</h5>
        <p>Hãy mua sắm và đặt hàng để xem đơn hàng của bạn tại đây.</p>
        <a href="sanpham.php" class="btn btn-primary mt-2">Mua sắm ngay</a>
    </div>
<?php else: ?>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Mã đơn hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><strong>#ORD<?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></strong></td>
                <td><?= date('d/m/Y H:i', strtotime($row['ngay_dat'])) ?></td>
                <td class="fw-bold text-danger"><?= number_format($row['tong_tien']) ?> VNĐ</td>
                <td>
                    <span class="badge 
                        <?php 
                        echo ($row['trang_thai'] == 'cho_xac_nhan') ? 'bg-warning' : 
                             (($row['trang_thai'] == 'da_xac_nhan') ? 'bg-info' : 
                             (($row['trang_thai'] == 'dang_giao') ? 'bg-primary' : 
                             (($row['trang_thai'] == 'da_giao') ? 'bg-success' : 'bg-danger')));
                        ?>">
                        <?= str_replace('_', ' ', $row['trang_thai']) ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
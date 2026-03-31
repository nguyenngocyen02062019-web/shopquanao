<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

$success = '';
$extra_msg = '';

if (isset($_GET['success'])) {
    if ($_GET['success'] === 'added') {
        $success = 'Thêm sản phẩm thành công!';
    } elseif ($_GET['success'] === 'updated') {
        $success = 'Cập nhật sản phẩm thành công!';
    } elseif ($_GET['success'] === 'deleted') {
        $success = 'Thao tác xóa đã được thực hiện!';
        $extra_msg = isset($_GET['msg']) ? $_GET['msg'] : 'Xóa sản phẩm thành công!';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">← Quay lại Dashboard</a>
        <span class="navbar-text">Xin chào, <?= htmlspecialchars($_SESSION['admin']['ho_ten']) ?></span>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quản lý Sản phẩm</h2>
        <a href="add.php" class="btn btn-success">+ Thêm sản phẩm mới</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?>
            <?php if (!empty($extra_msg)): ?>
                <br><small class="fw-normal"><?= htmlspecialchars($extra_msg) ?></small>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Tồn kho</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT p.*, c.ten_danh_muc 
                                FROM products p 
                                LEFT JOIN categories c ON p.danh_muc_id = c.id 
                                ORDER BY p.id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td>
                    <?php if ($row['anh']): ?>
                        <img src="../../uploads/<?= htmlspecialchars($row['anh']) ?>" width="60" height="60" style="object-fit:cover;">
                    <?php else: ?>
                        <span class="text-muted">Không có ảnh</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['ten_san_pham']) ?></td>
                <td class="fw-bold text-danger"><?= number_format($row['gia']) ?> đ</td>
                <td><?= htmlspecialchars($row['ten_danh_muc'] ?? 'Chưa có') ?></td>
                <td><?= $row['so_luong_ton'] ?></td>
                <td>
                    <?php if ($row['so_luong_ton'] > 0): ?>
                        <span class="badge bg-success">Còn hàng</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Hết hàng</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?\n\nLưu ý: Nếu sản phẩm đã có trong đơn hàng, nó sẽ chỉ bị chuyển sang trạng thái Hết hàng.')">
                        Xóa
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
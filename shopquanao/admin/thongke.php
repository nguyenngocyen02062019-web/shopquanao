<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/config.php';

// Thống kê cơ bản
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(tong_tien) as total FROM orders WHERE trang_thai != 'huy'")->fetch_assoc()['total'] ?? 0;

$today_revenue = $conn->query("SELECT SUM(tong_tien) as total FROM orders 
                               WHERE DATE(ngay_dat) = CURDATE() AND trang_thai != 'huy'")->fetch_assoc()['total'] ?? 0;

$month_revenue = $conn->query("SELECT SUM(tong_tien) as total FROM orders 
                               WHERE MONTH(ngay_dat) = MONTH(CURDATE()) 
                               AND YEAR(ngay_dat) = YEAR(CURDATE()) 
                               AND trang_thai != 'huy'")->fetch_assoc()['total'] ?? 0;

// Sản phẩm bán chạy nhất (Top 5)
$top_products = $conn->query("SELECT p.ten_san_pham, SUM(od.so_luong) as total_sold, SUM(od.so_luong * od.gia) as revenue
                              FROM order_details od
                              JOIN products p ON od.product_id = p.id
                              GROUP BY p.id
                              ORDER BY total_sold DESC
                              LIMIT 5");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê Doanh thu - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">← Quay lại Dashboard</a>
        <span class="navbar-text">Thống kê Doanh thu</span>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4">📊 Thống kê Doanh thu</h2>

    <div class="row g-4">
        <!-- Thẻ thống kê -->
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Tổng số đơn hàng</h5>
                    <h2><?= number_format($total_orders) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Tổng doanh thu</h5>
                    <h2><?= number_format($total_revenue) ?> VNĐ</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Doanh thu hôm nay</h5>
                    <h2><?= number_format($today_revenue) ?> VNĐ</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5>Doanh thu theo tháng hiện tại</h5>
                </div>
                <div class="card-body">
                    <h3 class="text-success"><?= number_format($month_revenue) ?> VNĐ</h3>
                </div>
            </div>
        </div>

        <!-- Top 5 sản phẩm bán chạy -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Top 5 sản phẩm bán chạy</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-end">Số lượng bán</th>
                                <th class="text-end">Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($row = $top_products->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['ten_san_pham']) ?></td>
                                <td class="text-end"><?= $row['total_sold'] ?></td>
                                <td class="text-end fw-bold"><?= number_format($row['revenue']) ?> VNĐ</td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include '../includes/config.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Shop Quần Áo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .card {
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.15);
        }
        .icon-big {
            font-size: 3.5rem;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                🛍️ Admin Shop Quần Áo
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    Xin chào, <strong><?= htmlspecialchars($_SESSION['admin']['ho_ten']) ?></strong>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="mb-5 text-center fw-bold">Bảng điều khiển quản trị</h1>

        <div class="row g-4">
            <!-- Quản lý Sản phẩm -->
            <div class="col-md-4">
                <div class="card h-100 text-center bg-primary text-white">
                    <div class="card-body">
                        <i class="fas fa-tshirt icon-big"></i>
                        <h4>Quản lý Sản phẩm</h4>
                        <p class="card-text">Thêm, sửa, xóa và quản lý toàn bộ sản phẩm</p>
                        <a href="products/list.php" class="btn btn-light mt-3">
                            <i class="fas fa-list"></i> Vào quản lý
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quản lý Đơn hàng -->
            <div class="col-md-4">
                <div class="card h-100 text-center bg-success text-white">
                    <div class="card-body">
                        <i class="fas fa-box icon-big"></i>
                        <h4>Quản lý Đơn hàng</h4>
                        <p class="card-text">Xem, xác nhận và cập nhật trạng thái đơn hàng</p>
                        <a href="orders/list.php" class="btn btn-light mt-3">
                            <i class="fas fa-clipboard-list"></i> Vào quản lý
                        </a>
                    </div>
                </div>
            </div>

            <!-- Thống kê Doanh thu -->
            <div class="col-md-4">
                <div class="card h-100 text-center bg-warning text-dark">
                    <div class="card-body">
                        <i class="fas fa-chart-bar icon-big"></i>
                        <h4>Thống kê Doanh thu</h4>
                        <p class="card-text">Xem báo cáo bán hàng và sản phẩm bán chạy</p>
                        <a href="thongke.php" class="btn btn-light mt-3">
                            <i class="fas fa-chart-line"></i> Xem thống kê
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <small class="text-muted">
                &copy; <?= date("Y") ?> Shop Quần Áo Ngọc Yến
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
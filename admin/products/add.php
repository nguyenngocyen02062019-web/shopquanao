<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_san_pham = trim($_POST['ten_san_pham']);
    $gia          = (float)$_POST['gia'];
    $mo_ta        = trim($_POST['mo_ta']);
    $danh_muc_id  = (int)$_POST['danh_muc_id'];
    $size         = trim($_POST['size']);
    $mau_sac      = trim($_POST['mau_sac']);
    $so_luong_ton = (int)$_POST['so_luong_ton'];
    $trang_thai   = isset($_POST['trang_thai']) ? 1 : 0;

    // Kiểm tra dữ liệu
    if ($gia <= 0) {
        $error = "Giá sản phẩm phải lớn hơn 0!";
    }
    if (empty($ten_san_pham)) {
        $error = "Vui lòng nhập tên sản phẩm!";
    }

    // Upload ảnh
    $anh = '';
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $target_dir = "../../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES['anh']['name'], PATHINFO_EXTENSION));
        $anh = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
        $target_file = $target_dir . $anh;

        if (!move_uploaded_file($_FILES['anh']['tmp_name'], $target_file)) {
            $error = "Không thể upload ảnh!";
        }
    }

    // Nếu không có lỗi thì thêm vào database
    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO products 
            (ten_san_pham, gia, mo_ta, anh, danh_muc_id, size, mau_sac, so_luong_ton, trang_thai) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sdssisssi", 
            $ten_san_pham, $gia, $mo_ta, $anh, $danh_muc_id, 
            $size, $mau_sac, $so_luong_ton, $trang_thai);

        if ($stmt->execute()) {
            header("Location: list.php?success=added");
            exit();
        } else {
            $error = "Thêm sản phẩm thất bại, vui lòng thử lại!";
        }
    }
}

// Lấy danh mục để hiển thị
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm mới - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Thêm sản phẩm mới</h2>
    <a href="list.php" class="btn btn-secondary mb-3">← Quay lại danh sách</a>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="ten_san_pham" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="gia" class="form-control" 
                           min="1000" placeholder="Ví dụ: 299000" required>
                    <small class="text-muted">Nhập số tiền, ví dụ: 299000 (không cần dấu chấm)</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="4"></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                    <select name="danh_muc_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['ten_danh_muc']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
    <label class="form-label">Size</label>
    <select name="size" class="form-select">
        <option value="">-- Chọn size --</option>
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
        <option value="XXL">XXL</option>
        <option value="3XL">3XL</option>
        <option value="Free size">Free size</option>
    </select>
</div>
                <div class="mb-3">
                    <label class="form-label">Màu sắc</label>
                    <input type="text" name="mau_sac" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Số lượng tồn kho</label>
                    <input type="number" name="so_luong_ton" class="form-control" value="50" min="0" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="trang_thai" class="form-check-input" checked>
                    <label class="form-check-label">Còn hàng</label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh sản phẩm</label>
                    <input type="file" name="anh" class="form-control" accept="image/*">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">Thêm sản phẩm</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
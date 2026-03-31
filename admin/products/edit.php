<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

$error = '';
$success = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Lấy thông tin sản phẩm hiện tại
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: list.php");
    exit();
}

// Xử lý khi submit form sửa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_san_pham = trim($_POST['ten_san_pham']);
    $gia          = (float)$_POST['gia'];
    $mo_ta        = trim($_POST['mo_ta']);
    $danh_muc_id  = (int)$_POST['danh_muc_id'];
    $size         = trim($_POST['size']);
    $mau_sac      = trim($_POST['mau_sac']);
    $so_luong_ton = (int)$_POST['so_luong_ton'];
    $trang_thai   = isset($_POST['trang_thai']) ? 1 : 0;

    if ($gia <= 0) {
        $error = "Giá sản phẩm phải lớn hơn 0!";
    }

    // Upload ảnh mới (nếu có)
    $anh = $product['anh']; // Giữ ảnh cũ nếu không upload mới
    if (isset($_FILES['anh']) && $_FILES['anh']['error'] == 0) {
        $target_dir = "../../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_ext = strtolower(pathinfo($_FILES['anh']['name'], PATHINFO_EXTENSION));
        $anh_new = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
        $target_file = $target_dir . $anh_new;

        if (move_uploaded_file($_FILES['anh']['tmp_name'], $target_file)) {
            // Xóa ảnh cũ nếu có
            if ($product['anh'] && file_exists($target_dir . $product['anh'])) {
                unlink($target_dir . $product['anh']);
            }
            $anh = $anh_new;
        } else {
            $error = "Không thể upload ảnh mới!";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("UPDATE products SET 
            ten_san_pham = ?, gia = ?, mo_ta = ?, anh = ?, 
            danh_muc_id = ?, size = ?, mau_sac = ?, 
            so_luong_ton = ?, trang_thai = ? 
            WHERE id = ?");

        $stmt->bind_param("sdssisssii", 
            $ten_san_pham, $gia, $mo_ta, $anh, $danh_muc_id, 
            $size, $mau_sac, $so_luong_ton, $trang_thai, $id);

        if ($stmt->execute()) {
            header("Location: list.php?success=updated");
            exit();
        } else {
            $error = "Cập nhật thất bại!";
        }
    }
}

// Lấy danh mục
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Sửa sản phẩm: <?= htmlspecialchars($product['ten_san_pham']) ?></h2>
    <a href="list.php" class="btn btn-secondary mb-3">← Quay lại danh sách</a>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="ten_san_pham" class="form-control" 
                           value="<?= htmlspecialchars($product['ten_san_pham']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giá (VNĐ) <span class="text-danger">*</span></label>
                    <input type="number" name="gia" class="form-control" 
                           min="1000" value="<?= $product['gia'] ?>" required>
                    <small class="text-muted">Ví dụ: 299000</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="4"><?= htmlspecialchars($product['mo_ta']) ?></textarea>
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Danh mục <span class="text-danger">*</span></label>
                    <select name="danh_muc_id" class="form-select" required>
                        <option value="">-- Chọn danh mục --</option>
                        <?php 
                        $categories->data_seek(0); // reset con trỏ
                        while($cat = $categories->fetch_assoc()): 
                            $selected = ($cat['id'] == $product['danh_muc_id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $cat['id'] ?>" <?= $selected ?>>
                                <?= htmlspecialchars($cat['ten_danh_muc']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
    <label class="form-label">Size</label>
    <select name="size" class="form-select">
        <option value="">-- Chọn size --</option>
        <option value="S" <?= ($product['size'] == 'S') ? 'selected' : '' ?>>S</option>
        <option value="M" <?= ($product['size'] == 'M') ? 'selected' : '' ?>>M</option>
        <option value="L" <?= ($product['size'] == 'L') ? 'selected' : '' ?>>L</option>
        <option value="XL" <?= ($product['size'] == 'XL') ? 'selected' : '' ?>>XL</option>
        <option value="XXL" <?= ($product['size'] == 'XXL') ? 'selected' : '' ?>>XXL</option>
        <option value="3XL" <?= ($product['size'] == '3XL') ? 'selected' : '' ?>>3XL</option>
        <option value="Free size" <?= ($product['size'] == 'Free size') ? 'selected' : '' ?>>Free size</option>
    </select>
</div>
                <div class="mb-3">
                    <label class="form-label">Màu sắc</label>
                    <input type="text" name="mau_sac" class="form-control" 
                           value="<?= htmlspecialchars($product['mau_sac']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Số lượng tồn kho</label>
                    <input type="number" name="so_luong_ton" class="form-control" 
                           value="<?= $product['so_luong_ton'] ?>" min="0" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="trang_thai" class="form-check-input" 
                           <?= $product['trang_thai'] == 1 ? 'checked' : '' ?>>
                    <label class="form-check-label">Còn hàng</label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh hiện tại</label><br>
                    <?php if ($product['anh']): ?>
                        <img src="../../uploads/<?= htmlspecialchars($product['anh']) ?>" width="150" class="mb-2"><br>
                    <?php endif; ?>
                    <label class="form-label">Chọn ảnh mới (nếu muốn thay)</label>
                    <input type="file" name="anh" class="form-control" accept="image/*">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">Cập nhật sản phẩm</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
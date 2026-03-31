<?php 
session_start();
include '../includes/config.php'; 
include '../includes/header.php'; 

// ==================== THÊM SẢN PHẨM VÀO GIỎ (có kiểm tra tồn kho) ====================
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $id  = (int)$_GET['add'];
    $qty = isset($_GET['qty']) && is_numeric($_GET['qty']) ? (int)$_GET['qty'] : 1;

    // Lấy thông tin sản phẩm + tồn kho
    $stmt = $conn->prepare("SELECT id, ten_san_pham, gia, anh, so_luong_ton 
                            FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if ($product) {
        // Giới hạn số lượng theo tồn kho
        if ($qty > $product['so_luong_ton']) {
            $qty = $product['so_luong_ton'];
        }
        if ($qty < 1) $qty = 1;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['quantity'] += $qty;
                // Không cho vượt tồn kho
                if ($item['quantity'] > $product['so_luong_ton']) {
                    $item['quantity'] = $product['so_luong_ton'];
                }
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'id'       => $product['id'],
                'name'     => $product['ten_san_pham'],
                'price'    => $product['gia'],
                'image'    => $product['anh'],
                'quantity' => $qty
            ];
        }

        header("Location: giohang.php?success=added");
        exit();
    }
}

// ==================== XÓA SẢN PHẨM ====================
if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $id) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                break;
            }
        }
    }
    header("Location: giohang.php");
    exit();
}

// ==================== CẬP NHẬT SỐ LƯỢNG ====================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    if (isset($_SESSION['cart'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            $qty = (int)$qty;
            if ($qty > 0) {
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $id) {
                        $item['quantity'] = $qty;
                        break;
                    }
                }
            }
        }
    }
    header("Location: giohang.php");
    exit();
}

$total = 0;
?>

<h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

<?php if (isset($_GET['success']) && $_GET['success'] == 'added'): ?>
    <div class="alert alert-success">Đã thêm sản phẩm vào giỏ hàng!</div>
<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info text-center py-5">
        <h4>Giỏ hàng của bạn đang trống</h4>
        <a href="sanpham.php" class="btn btn-primary mt-3">Mua sắm ngay</a>
    </div>
<?php else: ?>

<form method="POST">
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>Ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['cart'] as $key => $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
            <tr>
                <td>
                    <?php if ($item['image']): ?>
                        <img src="../uploads/<?= htmlspecialchars($item['image']) ?>" 
                             width="70" height="70" style="object-fit:cover;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price']) ?> VNĐ</td>
                <td>
                    <input type="number" name="quantity[<?= $item['id'] ?>]" 
                           value="<?= $item['quantity'] ?>" min="1" class="form-control" style="width:80px;">
                </td>
                <td class="fw-bold text-danger"><?= number_format($subtotal) ?> VNĐ</td>
                <td>
                    <a href="giohang.php?remove=<?= $item['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="4" class="text-end fs-5">Tổng tiền:</th>
                <th colspan="2" class="text-danger fs-4"><?= number_format($total) ?> VNĐ</th>
            </tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between mt-3">
        <button type="submit" name="update" class="btn btn-warning">Cập nhật giỏ hàng</button>
        <a href="thanhtoan.php" class="btn btn-success btn-lg">Tiến hành đặt hàng →</a>
    </div>
</form>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>
<?php 
session_start();
include '../includes/config.php'; 
include '../includes/header.php'; 

if (empty($_SESSION['cart'])) {
    header("Location: giohang.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten        = trim($_POST['ho_ten']);
    $email         = trim($_POST['email']);
    $so_dien_thoai = trim($_POST['so_dien_thoai']);
    $dia_chi       = trim($_POST['dia_chi']);
    $payment_method = $_POST['payment_method'] ?? 'COD';

    if (empty($ho_ten) || empty($email) || empty($so_dien_thoai) || empty($dia_chi)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        $out_of_stock = false;
        foreach ($_SESSION['cart'] as $item) {
            $check = $conn->query("SELECT so_luong_ton, ten_san_pham FROM products WHERE id = " . $item['id'])->fetch_assoc();
            if ($check && $item['quantity'] > $check['so_luong_ton']) {
                $error = "Sản phẩm '" . htmlspecialchars($check['ten_san_pham']) . "' chỉ còn " . $check['so_luong_ton'] . " sản phẩm!";
                $out_of_stock = true;
                break;
            }
        }

        if (!$out_of_stock) {
            $tong_tien = 0;
            foreach ($_SESSION['cart'] as $item) {
                $tong_tien += $item['price'] * $item['quantity'];
            }

            $user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : NULL;

            $stmt = $conn->prepare("INSERT INTO orders (user_id, tong_tien, trang_thai, payment_method) 
                                    VALUES (?, ?, 'cho_xac_nhan', ?)");
            $stmt->bind_param("ids", $user_id, $tong_tien, $payment_method);
            $stmt->execute();
            $order_id = $conn->insert_id;

            $stmt_detail = $conn->prepare("INSERT INTO order_details (order_id, product_id, so_luong, gia) VALUES (?, ?, ?, ?)");
            
            foreach ($_SESSION['cart'] as $item) {
                $stmt_detail->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                $stmt_detail->execute();

                $conn->query("UPDATE products SET so_luong_ton = so_luong_ton - {$item['quantity']} WHERE id = {$item['id']}");
            }

            unset($_SESSION['cart']);

            $success = "Đặt hàng thành công! Mã đơn hàng: #ORD" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
        }
    }
}
?>

<h2 class="mb-4">Thanh toán & Đặt hàng</h2>

<div class="row">
    <div class="col-md-7">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <h4><?= $success ?></h4>
                <p>Cảm ơn bạn đã mua hàng! Chúng tôi sẽ liên hệ sớm nhất.</p>
                <a href="index.php" class="btn btn-primary">Về trang chủ</a>
            </div>
        <?php else: ?>

        <form method="POST">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5>Thông tin giao hàng</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label>Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="ho_ten" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" name="so_dien_thoai" class="form-control" 
                               pattern="[0-9]{10,11}" maxlength="11"
                               placeholder="Ví dụ: 0855314934" 
                               onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                               required>
                        <small class="text-muted">Chỉ được nhập số (10 hoặc 11 chữ số)</small>
                    </div>
                    <div class="mb-3">
                        <label>Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                        <textarea name="dia_chi" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Hình thức thanh toán -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5>Hình thức thanh toán</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD" checked>
                        <label class="form-check-label" for="cod">Thanh toán khi nhận hàng (COD)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="bank" value="Chuyen khoan">
                        <label class="form-check-label" for="bank">Chuyển khoản ngân hàng</label>
                    </div>

                    <!-- Thông tin chuyển khoản + QR Code -->
                    <div id="bank_info" class="mt-4 p-4 border rounded bg-light" style="display: none;">
                        <h6>Thông tin chuyển khoản:</h6>
                        <p><strong>Ngân hàng:</strong> Vietcombank</p>
                        <p><strong>Số tài khoản:</strong> 0481000912749</p>
                        <p><strong>Chủ tài khoản:</strong> NGUYEN NGOC YEN</p>
                        <p><strong>Nội dung CK:</strong> #ORD + Mã đơn hàng của bạn</p>

                        <div class="text-center mt-4">
                            <p><strong>Quét mã QR để chuyển khoản nhanh:</strong></p>
                            <img src="qr_thanhtoan.png" 
                                 alt="QR Code Thanh toán" 
                                 class="img-fluid border p-3 rounded shadow" 
                                 style="max-width: 300px; background: white;">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 mt-4">Xác nhận đặt hàng</button>
        </form>
        <?php endif; ?>
    </div>

    <?php if (!$success): ?>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5>Tóm tắt đơn hàng</h5>
            </div>
            <div class="card-body">
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?= htmlspecialchars($item['name']) ?> (x<?= $item['quantity'] ?>)</span>
                        <span><?= number_format($subtotal) ?> VNĐ</span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>Tổng thanh toán:</span>
                    <span class="text-danger"><?= number_format($total) ?> VNĐ</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.getElementById('bank_info').style.display = 
            (this.value === 'Chuyen khoan') ? 'block' : 'none';
    });
});
</script>

<?php include '../includes/footer.php'; ?>
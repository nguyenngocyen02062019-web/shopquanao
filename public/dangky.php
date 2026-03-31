<?php 
include '../includes/config.php'; 
include '../includes/header.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = trim($_POST['ho_ten']);
    $email = trim($_POST['email']);
    $mat_khau = trim($_POST['mat_khau']);
    $so_dien_thoai = trim($_POST['so_dien_thoai']);

    if (empty($ho_ten) || empty($email) || empty($mat_khau)) {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        // Kiểm tra email đã tồn tại chưa
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email này đã được sử dụng!";
        } else {
            $mat_khau_hash = password_hash($mat_khau, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (ho_ten, email, mat_khau, so_dien_thoai, role) VALUES (?, ?, ?, ?, 'khach')");
            $stmt->bind_param("ssss", $ho_ten, $email, $mat_khau_hash, $so_dien_thoai);
            
            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
            } else {
                $error = "Đăng ký thất bại, vui lòng thử lại!";
            }
        }
    }
}
?>

<h2 class="mb-4">Đăng ký tài khoản</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Họ và tên</label>
                        <input type="text" name="ho_ten" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Số điện thoại</label>
                        <input type="tel" 
       name="so_dien_thoai" 
       class="form-control" 
       pattern="[0-9]{10,11}" 
       maxlength="11"
       placeholder="Ví dụ: 0855314934">
                    </div>
                    <div class="mb-3">
                        <label>Mật khẩu</label>
                        <input type="password" name="mat_khau" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng ký</button>
                </form>
                <div class="text-center mt-3">
                    Đã có tài khoản? <a href="dangnhap.php">Đăng nhập ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
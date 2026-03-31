<?php 
session_start();
include '../includes/config.php'; 
include '../includes/header.php'; 

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $mat_khau = trim($_POST['mat_khau']);

    $stmt = $conn->prepare("SELECT id, ho_ten, mat_khau, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($mat_khau, $user['mat_khau'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'ho_ten' => $user['ho_ten']
            ];
            header("Location: index.php");
            exit();
        } else {
            $error = "Mật khẩu không đúng!";
        }
    } else {
        $error = "Email không tồn tại!";
    }
}
?>

<h2 class="mb-4 text-center">Đăng nhập</h2>

<?php if ($error): ?>
    <div class="alert alert-danger text-center"><?= $error ?></div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Mật khẩu</label>
                        <input type="password" name="mat_khau" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
                </form>
                <div class="text-center mt-3">
                    Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
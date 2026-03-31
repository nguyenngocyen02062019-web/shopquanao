<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Kiểm tra sản phẩm có nằm trong đơn hàng nào không
    $check = $conn->query("SELECT COUNT(*) as total FROM order_details WHERE product_id = $id")->fetch_assoc();

    if ($check['total'] > 0) {
        // Có đơn hàng → Không xóa, chỉ chuyển sang hết hàng
        $conn->query("UPDATE products SET trang_thai = 0 WHERE id = $id");
        
        $message = "Sản phẩm này đã có trong đơn hàng nên không thể xóa. Đã chuyển sang trạng thái Hết hàng!";
    } else {
        // Không có đơn hàng nào → Xóa hoàn toàn + xóa ảnh
        $result = $conn->query("SELECT anh FROM products WHERE id = $id");
        if ($row = $result->fetch_assoc()) {
            if ($row['anh'] && file_exists("../../uploads/" . $row['anh'])) {
                unlink("../../uploads/" . $row['anh']);
            }
        }
        
        $conn->query("DELETE FROM products WHERE id = $id");
        $message = "Xóa sản phẩm thành công!";
    }

    // Chuyển hướng về danh sách với thông báo
    header("Location: list.php?success=deleted&msg=" . urlencode($message));
    exit();
}

header("Location: list.php");
exit();
?>
<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit();
}
include '../../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['trang_thai'];

    $valid_status = ['cho_xac_nhan', 'da_xac_nhan', 'dang_giao', 'da_giao', 'huy'];
    
    if (in_array($new_status, $valid_status)) {
        $stmt = $conn->prepare("UPDATE orders SET trang_thai = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
    }
}

header("Location: list.php");
exit();
?>
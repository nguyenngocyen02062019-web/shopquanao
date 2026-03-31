<?php
// Config cho InfinityFree
$host = 'sqlXXX.epizy.com';           // Thay XXX bằng số của bạn (xem trong Control Panel)
$dbname = 'epiz_XXXXXXX_shopquanao';  // Tên database bạn tạo
$username = 'epiz_XXXXXXX';           // Username database
$password = 'Mật khẩu database';      // Mật khẩu database

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
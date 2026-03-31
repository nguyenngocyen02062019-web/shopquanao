-- =============================================
-- Database: shopquanao
-- Tạo bởi: Grok - Hỗ trợ Nguyễn Ngọc Yến
-- =============================================

CREATE DATABASE IF NOT EXISTS shopquanao 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE shopquanao;

-- 1. Bảng danh mục
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng sản phẩm
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_san_pham VARCHAR(255) NOT NULL,
    gia DECIMAL(15,0) NOT NULL,
    mo_ta TEXT,
    anh VARCHAR(255),
    danh_muc_id INT,
    size VARCHAR(50),
    mau_sac VARCHAR(100),
    so_luong_ton INT DEFAULT 0,
    trang_thai TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (danh_muc_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 3. Bảng người dùng
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    mat_khau VARCHAR(255) NOT NULL,
    so_dien_thoai VARCHAR(20),
    dia_chi TEXT,
    role ENUM('admin', 'khach') DEFAULT 'khach',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Bảng đơn hàng
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    tong_tien DECIMAL(15,0) NOT NULL,
    trang_thai ENUM('cho_xac_nhan', 'da_xac_nhan', 'dang_giao', 'da_giao', 'huy') DEFAULT 'cho_xac_nhan',
    payment_method VARCHAR(50) DEFAULT 'COD',
    ngay_dat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Bảng chi tiết đơn hàng
CREATE TABLE IF NOT EXISTS order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    so_luong INT NOT NULL,
    gia DECIMAL(15,0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- =============================================
-- THÊM DỮ LIỆU MẪU
-- =============================================

-- Thêm danh mục
INSERT INTO categories (ten_danh_muc) VALUES 
('Áo Thun'),
('Quần Jeans'),
('Áo Khoác'),
('Đồ Bộ'),
('Váy Đầm'),
('Phụ kiện');

-- Thêm admin mặc định
INSERT INTO users (ho_ten, email, mat_khau, role) VALUES 
('Admin', 'admin@shop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Lưu ý: Mật khẩu là "123456" (đã hash)

-- Thêm một số sản phẩm mẫu (bạn có thể thêm nhiều hơn)
INSERT INTO products (ten_san_pham, gia, mo_ta, danh_muc_id, size, mau_sac, so_luong_ton, trang_thai) VALUES
('Đồ bộ ngắn caro hồng', 159000, 'Đồ bộ ngắn dễ thương', 4, 'Free size', 'Hồng', 50, 1),
('Quần jean ống rộng đen wash', 220000, 'Quần jean ống rộng phong cách', 2, 'M', 'Đen', 30, 1),
('Quần jean ống rộng xanh wash', 219000, 'Quần jean ống rộng cá tính', 2, 'L', 'Xanh', 25, 1),
('Áo khoác da form rộng basic', 325000, 'Áo khoác da dáng rộng', 3, 'L', 'Trắng', 15, 1);

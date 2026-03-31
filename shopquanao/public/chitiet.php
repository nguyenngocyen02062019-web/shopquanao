<?php 
include '../includes/config.php'; 
include '../includes/header.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT p.*, c.ten_danh_muc FROM products p 
                        LEFT JOIN categories c ON p.danh_muc_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "<h2 class='text-center mt-5'>Sản phẩm không tồn tại hoặc đã bị xóa!</h2>";
    include '../includes/footer.php';
    exit();
}
?>

<div class="row">
    <div class="col-md-5">
        <?php if($product['anh']): ?>
            <img src="../uploads/<?= htmlspecialchars($product['anh']) ?>" 
                 class="img-fluid rounded shadow" 
                 alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">
        <?php else: ?>
            <img src="https://via.placeholder.com/400x400?text=No+Image" 
                 class="img-fluid rounded shadow">
        <?php endif; ?>
    </div>
    
    <div class="col-md-7">
        <h2><?= htmlspecialchars($product['ten_san_pham']) ?></h2>
        <p class="text-muted">Danh mục: <strong><?= htmlspecialchars($product['ten_danh_muc'] ?? 'Không có') ?></strong></p>
        
        <h3 class="text-danger fw-bold"><?= number_format($product['gia']) ?> VNĐ</h3>
        
        <hr>
        
        <p><strong>Size:</strong> <?= htmlspecialchars($product['size'] ?: 'Đang cập nhật') ?></p>
        <p><strong>Màu sắc:</strong> <?= htmlspecialchars($product['mau_sac'] ?: 'Đang cập nhật') ?></p>
        <p><strong>Tồn kho:</strong> 
            <?php if($product['so_luong_ton'] > 0): ?>
                <span class="text-success"><?= $product['so_luong_ton'] ?> sản phẩm</span>
            <?php else: ?>
                <span class="text-danger">Hết hàng</span>
            <?php endif; ?>
        </p>
        
        <hr>
        <h5>Mô tả sản phẩm:</h5>
        <p><?= nl2br(htmlspecialchars($product['mo_ta'])) ?></p>
        
        <?php if($product['so_luong_ton'] > 0): ?>
            <button onclick="addToCartWithQuantity(<?= $product['id'] ?>, <?= $product['so_luong_ton'] ?>)" 
                    class="btn btn-success btn-lg mt-4">
                <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
            </button>
        <?php else: ?>
            <button class="btn btn-secondary btn-lg mt-4" disabled>Hết hàng</button>
        <?php endif; ?>
    </div>
</div>

<script>
function addToCartWithQuantity(productId, stock) {
    let quantity = prompt(`Nhập số lượng muốn mua (Tồn kho hiện tại: ${stock} sản phẩm):`, "1");
    
    if (quantity === null) return; // Người dùng nhấn Cancel
    
    quantity = parseInt(quantity);
    
    if (isNaN(quantity) || quantity <= 0) {
        alert("Số lượng phải lớn hơn 0!");
        return;
    }
    
    if (quantity > stock) {
        alert(`Số lượng vượt quá tồn kho! Chỉ còn ${stock} sản phẩm.`);
        return;
    }
    
    // Chuyển hướng sang giỏ hàng với số lượng
    window.location.href = `giohang.php?add=${productId}&qty=${quantity}`;
}
</script>

<?php include '../includes/footer.php'; ?>
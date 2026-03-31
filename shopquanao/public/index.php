<?php 
include '../includes/config.php'; 
include '../includes/header.php'; 
?>

<div class="container-fluid mt-4">

    <h2 class="text-center mt-4 mb-4">Tất cả sản phẩm</h2>

    <div class="row">
        <?php
        $result = $conn->query("SELECT p.*, c.ten_danh_muc 
                                FROM products p 
                                LEFT JOIN categories c ON p.danh_muc_id = c.id 
                                WHERE p.trang_thai = 1 
                                ORDER BY p.id DESC");

        if ($result && $result->num_rows > 0):
            while($row = $result->fetch_assoc()):
        ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    
                    <?php if(!empty($row['anh'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($row['anh']) ?>" 
                             class="card-img-top" 
                             style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://picsum.photos/300/250" 
                             class="card-img-top" 
                             style="height: 250px; object-fit: cover;">
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">
                            <?= htmlspecialchars($row['ten_san_pham']) ?>
                        </h6>

                        <p class="text-danger fw-bold">
                            <?= number_format($row['gia']) ?> VNĐ
                        </p>

                        <p class="card-text text-muted small">
                            <?= htmlspecialchars($row['ten_danh_muc'] ?? 'Không có danh mục') ?>
                        </p>
                        
                        <div class="mt-auto">
                            <a href="chitiet.php?id=<?= $row['id'] ?>" 
                               class="btn btn-primary w-100">
                               Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php 
            endwhile;
        else:
        ?>
            <div class="col-12 text-center py-5">
                <div class="alert alert-info">
                    Chưa có sản phẩm nào trong cửa hàng.
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
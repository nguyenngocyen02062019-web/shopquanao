<?php 
include '../includes/config.php'; 
include '../includes/header.php'; 

// Lấy danh mục để hiển thị sidebar
$categories = $conn->query("SELECT * FROM categories");

// Xử lý tìm kiếm và lọc danh mục
$where = "WHERE 1=1";
$params = [];
$types = "";

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) && is_numeric($_GET['category']) ? (int)$_GET['category'] : 0;

if (!empty($search)) {
    $where .= " AND p.ten_san_pham LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

if ($category > 0) {
    $where .= " AND p.danh_muc_id = ?";
    $params[] = $category;
    $types .= "i";
}

$sql = "SELECT p.*, c.ten_danh_muc 
        FROM products p 
        LEFT JOIN categories c ON p.danh_muc_id = c.id 
        $where 
        ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<h2 class="mb-4">Tất cả sản phẩm</h2>

<!-- Ô tìm kiếm -->
<form method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" name="search" class="form-control" 
               placeholder="Tìm kiếm tên sản phẩm..." 
               value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary" type="submit">Tìm kiếm</button>
        <?php if (!empty($search)): ?>
            <a href="sanpham.php" class="btn btn-secondary">Xóa tìm kiếm</a>
        <?php endif; ?>
    </div>
</form>

<div class="row">
    <!-- Sidebar Danh mục -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <strong>Danh mục</strong>
            </div>
            <div class="list-group list-group-flush">
                <a href="sanpham.php" class="list-group-item list-group-item-action <?= $category == 0 ? 'active' : '' ?>">
                    Tất cả sản phẩm
                </a>
                <?php 
                $categories->data_seek(0); // reset pointer
                while($cat = $categories->fetch_assoc()): 
                    $active = ($category == $cat['id']) ? 'active' : '';
                ?>
                    <a href="sanpham.php?category=<?= $cat['id'] ?>" 
                       class="list-group-item list-group-item-action <?= $active ?>">
                        <?= htmlspecialchars($cat['ten_danh_muc']) ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="col-md-9">
        <div class="row">
            <?php
            if ($result->num_rows == 0) {
                echo "<p class='col-12 text-center'>Không tìm thấy sản phẩm nào.</p>";
            }

            while($row = $result->fetch_assoc()):
            ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        <?php if($row['anh']): ?>
                            <img src="../uploads/<?= htmlspecialchars($row['anh']) ?>" 
                                 class="card-img-top" style="height: 220px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x250?text=No+Image" 
                                 class="card-img-top" style="height: 220px; object-fit: cover;">
                        <?php endif; ?>
                        
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?= htmlspecialchars($row['ten_san_pham']) ?></h6>
                            <p class="text-danger fw-bold"><?= number_format($row['gia']) ?> VNĐ</p>
                            <p class="card-text text-muted small"><?= htmlspecialchars($row['ten_danh_muc'] ?? 'Không có danh mục') ?></p>
                            
                            <div class="mt-auto">
                                <a href="chitiet.php?id=<?= $row['id'] ?>" class="btn btn-primary w-100">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
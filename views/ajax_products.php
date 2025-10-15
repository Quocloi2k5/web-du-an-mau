<?php
require_once __DIR__ . '/../db.php';

session_start();

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$search = $_GET['search'] ?? '';
$where = [];
$params = [];
$types = '';

if (!empty($search)) {
    $where[] = "name LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}
if ($category_id > 0) {
    $where[] = "category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$sql = "SELECT * FROM products $where_sql ORDER BY id DESC";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($product = $result->fetch_assoc()): ?>
        <div class="col">
            <div class="card product-card shadow-sm border-0">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img-top product-image" loading="lazy">
                <div class="card-body p-2">
                    <h6 class="card-title mb-1 product-title"><?= htmlspecialchars($product['name']) ?></h6>
                </div>
                <p class="product-price"><?= number_format($product['price'], 0, '', ',') ?> VNĐ</p>
                <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm w-100"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
            </div>
        </div>
    <?php endwhile;
} else {
    echo "<p class='text-center'>" . ($lang['no_product_found'] ?? 'Không tìm thấy sản phẩm nào.') . "</p>";
}
?>
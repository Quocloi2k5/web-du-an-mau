<?php
require_once __DIR__ . '/../db.php';
global $conn;
// Lấy tên danh mục từ CSDL nếu chưa có
$category_name = $lang['not_updated'] ?? 'Chưa cập nhật';
if (isset($product['category_id'])) {
    $stmt = $conn->prepare("SELECT category_name FROM categories WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $product['category_id']);
        $stmt->execute();
        $stmt->bind_result($cat_name);
        if ($stmt->fetch()) {
            $category_name = $cat_name;
        }
        $stmt->close();
    }
}
?>
<div class="detail-detail">
    <div class="detail-image-wrapper">
        <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" alt="views/admin/<?= htmlspecialchars($product['name']) ?>" class="detail-image">
    </div>

    <div class="detail-info">
        <h2 class="detail-title"><?= htmlspecialchars($product['name']) ?></h2>
        <p class="detail-price"><?= $lang['price'] ?? 'Giá' ?>: <?= number_format($product['price'], 0, '', ',') ?>₫</p>
        <p class="detail-meta"><strong><?= $lang['category'] ?? 'Danh mục' ?>:</strong> <?= htmlspecialchars($category_name) ?></p>
        <p class="detail-meta"><strong><?= $lang['brand'] ?? 'Thương hiệu' ?>:</strong> <?= htmlspecialchars($product['brand'] ?? ($lang['not_updated'] ?? 'Chưa cập nhật')) ?></p>
        <p class="detail-meta"><strong><?= $lang['status'] ?? 'Tình trạng' ?>:</strong> <?= htmlspecialchars($product['status'] ?? ($lang['not_updated'] ?? 'Chưa cập nhật')) ?></p>
        <p class="detail-description">
            <strong><?= $lang['description'] ?? 'Mô tả sản phẩm' ?>:</strong><br>
            <?= nl2br(htmlspecialchars($product['description'] ?? ($lang['no_description'] ?? 'Chưa có mô tả cho sản phẩm này.'))) ?>
        </p>

        <!-- FORM thêm sản phẩm vào giỏ -->
        <?php if (isset($product['status']) && $product['status'] === 'Còn hàng'): ?>
            <form method="POST" action="?page=cart">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                <label><?= $lang['quantity'] ?? 'Số lượng' ?>:
                    <input type="number" name="quantity" value="1" min="1" required style="width: 60px;">
                </label>
                <button type="submit" name="add_to_cart"><?= $lang['add_to_cart'] ?? 'Thêm vào giỏ' ?></button>
            </form>
        <?php else: ?>
            <div class="alert alert-danger mt-3"><?= $lang['out_of_stock'] ?? 'Sản phẩm này hiện đã hết hàng!' ?></div>
        <?php endif; ?>

        <div class="back-link">
            <a href="?page=home">← <?= $lang['back_to_list'] ?? 'Quay lại danh sách sản phẩm' ?></a>
        </div>
    </div>
</div>
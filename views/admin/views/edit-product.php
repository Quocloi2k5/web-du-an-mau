<?php
// Đảm bảo các biến luôn tồn tại để tránh lỗi
$product = $product ?? [];
$categories = $categories ?? [];
$statuses = $statuses ?? [
    'Còn hàng' => 'Còn hàng',
    'Hết hàng' => 'Hết hàng'
];
?>
<h2 class="edit-product-title">Sửa sản phẩm #<?= htmlspecialchars($product['id'] ?? '') ?></h2>

<form method="post" action="" enctype="multipart/form-data" class="edit-product-form">
    <label for="name" class="edit-product-label">Tên sản phẩm:</label>
    <input type="text" id="name" name="name" class="edit-product-input" required value="<?= htmlspecialchars($product['name'] ?? '') ?>">

    <label for="price" class="edit-product-label">Giá:</label>
    <input type="text" id="price" name="price" class="edit-product-input" required value="<?= htmlspecialchars($product['price'] ?? '') ?>">

    <label for="category" class="edit-product-label"><?= $lang['category'] ?? 'Danh mục' ?>:</label>
    <select name="category_id" class="edit-product-select" required>
        <?php foreach ($categories as $id => $cat): ?>
            <option value="<?= $id ?>" <?= (isset($product['category_id']) && $product['category_id'] == $id) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['category_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="brand" class="edit-product-label">Thương hiệu:</label>
    <input type="text" id="brand" name="brand" class="edit-product-input" value="<?= htmlspecialchars($product['brand'] ?? '') ?>">

    <label for="status" class="edit-product-label">Tình trạng:</label>
    <select id="status" name="status" class="edit-product-select" required>
        <?php foreach ($statuses as $value => $label): ?>
            <option value="<?= $value ?>" <?= (isset($product['status']) && $product['status'] === $value) ? 'selected' : '' ?>>
                <?= htmlspecialchars($label) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="description" class="edit-product-label">Mô tả sản phẩm:</label>
    <textarea id="description" name="description" class="edit-product-input" rows="4" required><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

    <label for="image" class="edit-product-label">Ảnh sản phẩm:</label>
    <input type="file" id="image" name="image" class="edit-product-input" accept="image/*">

    <!-- Hiển thị ảnh hiện tại nếu có -->
    <?php if (!empty($product['image'])): ?>
        <div class="current-image">
            <p>Ảnh hiện tại:</p>
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="Ảnh hiện tại" width="100">
            <input type="hidden" name="old_image" value="<?= htmlspecialchars($product['image']) ?>">
        </div>
    <?php endif; ?>

    <button type="submit" class="edit-product-button">Cập nhật</button>
</form>

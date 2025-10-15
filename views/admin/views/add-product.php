<?php
$product = $product ?? [
    'name' => '',
    'price' => '',
    'category_id' => '',
    'brand' => '',
    'status' => '',
    'description' => '',
    'image' => '',
];
$statuses = [$lang['in_stock'] ?? 'Còn hàng', $lang['out_of_stock_short'] ?? 'Hết hàng'];
?>

<h2>
    <?= isset($product['id'])
        ? ($lang['edit_product'] ?? 'Sửa sản phẩm') . " #{$product['id']}"
        : ($lang['add_product'] ?? 'Thêm sản phẩm mới') ?>
</h2>
<form method="post" action="" enctype="multipart/form-data" class="product-form addproduct">
    <label for="name" class="form-label"><?= $lang['product_name'] ?? 'Tên sản phẩm' ?>:</label>
    <input type="text" id="name" name="name" class="form-input" value="<?= htmlspecialchars($product['name']) ?>" required>

    <label for="price" class="form-label"><?= $lang['price'] ?? 'Giá' ?>:</label>
    <input type="text" id="price" name="price" class="form-input" value="<?= htmlspecialchars($product['price']) ?>" required>

    <label for="category" class="form-label"><?= $lang['category'] ?? 'Danh mục' ?>:</label>
    <select name="category_id" class="edit-product-select">
        <?php foreach ($categories as $id => $cat): ?>
            <option value="<?= $id ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="brand" class="form-label"><?= $lang['brand'] ?? 'Thương hiệu' ?>:</label>
    <input type="text" id="brand" name="brand" class="form-input" value="<?= htmlspecialchars($product['brand']) ?>">

    <label for="status" class="form-label"><?= $lang['status'] ?? 'Tình trạng' ?>:</label>
    <select id="status" name="status" class="form-select">
        <?php foreach ($statuses as $status): ?>
            <option value="<?= $status ?>" <?= $status == $product['status'] ? 'selected' : '' ?>>
                <?= $status ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="description" class="form-label"><?= $lang['description'] ?? 'Mô tả sản phẩm' ?>:</label>
    <textarea id="description" name="description" class="form-input" rows="4" required><?= htmlspecialchars($product['description']) ?></textarea>

    <!-- Các trường khác như tên, giá, danh mục... -->
    <div class="form-group">
        <label for="image">Ảnh sản phẩm:</label>
        <input type="file" name="image" id="image" />
    </div>

    <button type="submit" class="form-button">
        <?= isset($product['id']) ? ($lang['update'] ?? 'Cập nhật') : ($lang['add'] ?? 'Thêm') ?>
    </button>
</form>
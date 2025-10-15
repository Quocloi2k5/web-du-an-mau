<?php
// Lấy giá trị order và dir từ URL
$order = $_GET['order'] ?? 'id';
$dir = $_GET['dir'] ?? 'asc';
?>

<h2>Quản lý sản phẩm </h2>

<a href="?page=admin-add-product" class="add-product-btn">Thêm sản phẩm</a>

<table class="adminproducts" border="1" cellpadding="8" cellspacing="0" style="width:100%; margin-top:15px;">
    <thead>
        <tr>
            <th><?= sort_link('ID', 'id', $order, $dir) ?></th>
            <th><?= sort_link('Tên', 'name', $order, $dir) ?></th>
            <th><?= sort_link('Giá', 'price', $order, $dir) ?></th>
            <th><?= sort_link('Danh mục', 'category_id', $order, $dir) ?></th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $id => $p): ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= number_format($p['price'], 0, ',', '.') ?>₫</td>
                    <td>
                        <?php
                            $cat_id = $p['category_id'] ?? null;
                            echo isset($categories[$cat_id])
                                ? htmlspecialchars($categories[$cat_id]['category_name'])
                                : ($lang['unknown'] ?? 'Không rõ');
                        ?>
                    </td>
                    <td>
                        <?php if (!empty($p['image'])): ?>
                            <img src="<?= htmlspecialchars($p['image']) ?>" width="50" alt="<?= htmlspecialchars($p['name']) ?>">
                        <?php else: ?>
                            <em>(Không có ảnh)</em>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?page=admin-edit-product&id=<?= $id ?>">
                            <?= $lang['edit'] ?? 'Sửa' ?>
                        </a> |
                        <a href="?page=admin-delete-product&id=<?= $id ?>" onclick="return confirm('Bạn có chắc muốn xóa?');">
                            <?= $lang['delete'] ?? 'Xóa' ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center;">Không có sản phẩm nào.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

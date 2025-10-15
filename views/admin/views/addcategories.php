<div class="addcategories">
    <h2>
        <?php echo isset($edit_category) && $edit_category ? 'Sửa danh mục' : 'Thêm danh mục'; ?>
    </h2>

    <form method="post" enctype="multipart/form-data">
        <?php if (isset($edit_category) && $edit_category): ?>
            <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
        <?php endif; ?>

        <input type="text" name="category_name" required
            value="<?php echo isset($edit_category) ? $edit_category['category_name'] : ''; ?>"
            placeholder="Tên danh mục">

        <input type="file" name="image_file" accept="image/*" <?php echo isset($edit_category) ? '' : 'required'; ?>>

        <?php if (isset($edit_category) && $edit_category['image']): ?>
            <br><img src="<?php echo $edit_category['image']; ?>" width="80" style="margin-top: 8px;">
        <?php endif; ?>

        <?php if (isset($edit_category) && $edit_category && $edit_category['image']): ?>
            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_category['image']); ?>">
        <?php endif; ?>

        <button type="submit" formaction="?page=<?php echo isset($edit_category) ? 'admin-edit-category' : 'admin-add-category'; ?>">
            <?php echo isset($edit_category) ? 'Cập nhật' : 'Thêm'; ?>
        </button>

        <?php if (isset($edit_category)): ?>
            <a href="?page=admin-categories" style="margin-left: 10px;">Hủy</a>
        <?php endif; ?>
    </form>

    <h3>Danh sách danh mục</h3> 
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($categories as $row): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['category_name']; ?></td>
                <td>
                    <?php if (!empty($row['image'])): ?>
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" width="60">
                    <?php endif; ?>

                </td>
                <td>
                    <a href="?page=admin-categories&edit=<?php echo $row['id']; ?>">Sửa</a> |
                    <a href="?page=admin-delete-category&id=<?php echo $row['id']; ?>"
                        onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

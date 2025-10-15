<h2>Quản lý tài khoản</h2>
<a href="?page=admin-add-account" class="btn btn-primary" style="margin-bottom: 15px;">Thêm tài khoản mới</a>


<table class="manageAccounts" border="1" cellpadding="8" cellspacing="0" style="width:100%;">
    <tr>
        <th><?= $lang['username'] ?? 'Tên đăng nhập' ?></th>
        <th>Email</th>
        <th><?= $lang['role'] ?? 'Quyền' ?></th>
        <th><?= $lang['action'] ?? 'Hành động' ?></th>
    </tr>
    <?php if (!empty($accounts)): ?>
        <?php foreach($accounts as $acc): ?>
        <tr>
            <td><?= htmlspecialchars($acc['username']) ?></td>
            <td><?= htmlspecialchars($acc['email']) ?></td>
            <td><?= htmlspecialchars($acc['role']) ?></td>
            <td>
                <?php if ($acc['id'] != 1): // không cho xóa admin mặc định ?>
                <a href="?page=admin-delete-account&id=<?= $acc['id'] ?>" onclick="return confirm('<?= $lang['confirm_delete_account'] ?? 'Bạn có chắc muốn xóa tài khoản này?' ?>');"><?= $lang['delete'] ?? 'Xóa' ?></a>
                <?php else: ?>
                -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="4"><?= $lang['no_account'] ?? 'Chưa có tài khoản nào' ?></td></tr>
    <?php endif; ?>
</table>
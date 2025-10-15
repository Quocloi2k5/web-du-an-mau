
<div class="account-info">
<h2>👤 <?= $lang['account_info'] ?? 'Thông tin tài khoản' ?></h2>

<div>
    <p><strong><?= $lang['username'] ?? 'Tên đăng nhập' ?>:</strong> <?= $_SESSION['username'] ?></p>

    <?php if (isset($_SESSION['email'])): ?>
        <p><strong><?= $lang['email'] ?? 'Email' ?>:</strong> <?= $_SESSION['email'] ?></p>
    <?php endif; ?>

    <p><strong><?= $lang['role'] ?? 'Vai trò' ?>:</strong> <?= $_SESSION['role'] ?></p>
</div>
<form method="post" onsubmit="return confirm('<?= $lang['confirm_delete'] ?? 'Bạn có chắc chắn muốn xóa tài khoản không?' ?>');">
    <button type="submit" name="action" value="delete"><?= $lang['delete_account'] ?? 'Xóa tài khoản' ?></button>
</form>
</div>
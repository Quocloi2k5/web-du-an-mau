<?php

require_once __DIR__ . '/../controllers/AccountController.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $message = AccountController::login($username, $password);
}
?>
<?php if (isset($_GET['reason']) && $_GET['reason'] === 'admin_logout'): ?>
    <div class="login-message">Tài khoản admin không được phép truy cập trang người dùng. Đã tự động đăng xuất.</div>
<?php endif; ?>

<div class="login-container">
    <form method="post" class="login-form">
        <h2 class="login-title"><?= $lang['login'] ?? 'Đăng nhập' ?></h2>

        <?php if (!empty($message)) : ?>
            <div class="login-message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="username"><?= $lang['username'] ?? 'Tên đăng nhập' ?>:</label>
            <input type="text" name="username" id="username" required>
        </div>

        <div class="form-group">
            <label for="password"><?= $lang['password'] ?? 'Mật khẩu' ?>:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <button type="submit" class="login-button"><?= $lang['login'] ?? 'Đăng nhập' ?></button>

        <div class="extra-links">
            <p class="forgot-password">
                <a href="index.php?page=forgot-password"><?= $lang['forgot_password'] ?? 'Quên mật khẩu?' ?></a>
            </p>
            <p class="register-link">
                <?= $lang['no_account'] ?? 'Chưa có tài khoản?' ?> 
                <a href="index.php?page=register"><?= $lang['register'] ?? 'Đăng ký' ?></a>
            </p>
        </div>
    </form>
</div>
<?php if (isset($_GET['reset']) && $_GET['reset'] === 'success'): ?>
    <div class="login-message success">Mật khẩu đã được đặt lại thành công.</div>
<?php endif; ?>
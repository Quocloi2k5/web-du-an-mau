<div class="register-container">
    <form method="POST" action="index.php?page=register" class="register-form">
        <h2><?= $lang['register'] ?? 'Đăng ký tài khoản' ?></h2>

        <?php if (!empty($error)): ?>
            <p style="color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <div class="form-group">
            <label for="username"><?= $lang['username'] ?? 'Tên đăng nhập' ?>:</label>
            <input type="text" id="username" name="username" required minlength="3" maxlength="50"
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email"><?= $lang['email'] ?? 'Email' ?>:</label>
            <input type="email" id="email" name="email" required
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="password"><?= $lang['password'] ?? 'Mật khẩu' ?>:</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>

        <div class="form-group">
            <button type="submit" class="btn-submit"><?= $lang['register'] ?? 'Đăng ký' ?></button>
        </div>

        <div class="text-center">
            <p class="forgot-password">
                <a href="index.php?page=forgot-password"><?= $lang['forgot_password'] ?? 'Quên mật khẩu?' ?></a>
            </p>
            <p><?= $lang['have_account'] ?? 'Đã có tài khoản?' ?> 
                <a href="index.php?page=login"><?= $lang['login'] ?? 'Đăng nhập' ?></a></p>
        </div>
    </form>
</div>

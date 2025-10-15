<div class="add-account-container" style="max-width:400px; margin:auto; padding:20px; border:1px solid #ccc; border-radius:6px;">
    <h2>Thêm tài khoản mới</h2>
    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Mật khẩu:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select><br><br>

        <button type="submit">Thêm tài khoản</button>
        <a href="?page=admin-accounts" style="margin-left: 10px;">Hủy</a>
    </form>
</div>

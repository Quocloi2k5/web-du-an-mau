<?php
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = $lang['invalid_email'];
    } else {
        // Kiểm tra email có tồn tại không và lấy role
        $stmt = $conn->prepare("SELECT id, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if ($user['role'] === 'admin') {
                $message = $lang['admin_cannot_reset'];
            } else {
                $_SESSION['reset_email'] = $email;
                header("Location: index.php?page=reset-password");
                exit;
            }
        } else {
            $message = $lang['email_not_found'];
        }
    }
}
?>

<div class="forgot-password-container">
    <form method="post" class="forgot-password-form">
        <h2>Đổi mật khẩu</h2>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="email">Hãy nhập email của bạn:</label>
            <input type="email" name="email" id="email" required>
        </div>

        <button type="submit">Tiếp tục</button>
        <p><a href="index.php?page=login">← Quay lại đăng nhập</a></p>
    </form>
</div>

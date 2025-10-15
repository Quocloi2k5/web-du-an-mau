<?php
require_once 'db.php';

if (!isset($_SESSION['reset_email'])) {
    header('Location: index.php?page=forgot-password');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($newPassword) < 6) {
        $message = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Xác nhận mật khẩu không khớp.';
    } else {
        $email = $_SESSION['reset_email'];
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $hashedPassword, $email);

        if ($stmt->execute()) {
            unset($_SESSION['reset_email']);
            header("Location: index.php?page=login&reset=success");
            exit;
        } else {
            $message = "Lỗi khi cập nhật mật khẩu.";
        }
    }
}
?>

<div class="reset-password-container">
    <form method="post" class="reset-password-form">
        <h2>🔁 Đặt lại mật khẩu</h2>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="new_password">Mật khẩu mới:</label>
            <input type="password" name="new_password" id="new_password" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Xác nhận mật khẩu:</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div>

        <button type="submit">Cập nhật mật khẩu</button>
        <p><a href="index.php?page=login">← Quay lại đăng nhập</a></p>
    </form>
</div>

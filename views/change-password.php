<?php
require_once 'db.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

// Không cho admin đổi mật khẩu
if ($_SESSION['user']['role'] === 'admin') {
    echo "<div style='color:red; text-align:center; margin-top:50px;'>{$lang['admin_cannot_change']}</div>";
    exit;
}

$message = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $userId = $_SESSION['user']['id'];

    // Lấy mật khẩu hiện tại từ CSDL
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($current, $user['password'])) {
        $message = $lang['error_current_password'];
    } elseif (strlen($new) < 6) {
        $message = $lang['error_short_password'];
    } else {
        // Cập nhật mật khẩu mới
        $hashed = password_hash($confirm, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->bind_param("si", $hashed, $userId);
        if ($update->execute()) {
            $success = $lang['success_password_changed'];
        } else {
            $message = $lang['error_update_failed'];
        }
    }
}
?>

<div class="change-password-container">
    <form method="post" class="change-password-form">
        <h2>Đổi mật khẩu</h2>

        <?php if ($message): ?>
            <div class="error"><?= htmlspecialchars($message) ?></div>
        <?php elseif ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="current_password">Nhập mật khẩu hiện tại:</label>
            <input type="password" name="current_password" required>
        </div>

        <div class="form-group">
            <label for="new_password">Nhập mật khẩu mới:</label>
            <input type="password" name="new_password" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu mới:</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button type="submit">Cập nhật</button>
        <p><a href="index.php?page=account-info">Quay về thông tin tài khoản</a></p>
    </form>
</div>

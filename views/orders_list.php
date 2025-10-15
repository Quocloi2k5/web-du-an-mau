<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db.php';
global $conn;

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user_id = $_SESSION['user']['id'];

// Truy vấn đơn hàng của người dùng
$sql = "SELECT id, customer_name, status, created_at, total_amount FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Lỗi câu lệnh SQL: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="orderList">
    <h2>Danh sách đơn hàng của bạn</h2>

    <nav class="cart-nav">
        <a href="index.php?page=cart" class="cartbtn">Quay lại giỏ hàng</a>
    </nav>

    <?php if ($result->num_rows === 0): ?>
        <p><?= $lang['no_orders'] ?></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Id đơn hàng</th>
                    <th>Tên khách hàng</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Tổng tiền</th>
                    <th>Chi tiết</th>
                    <th>hoạt động</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalAll = 0;
                while ($order = $result->fetch_assoc()):
                    $totalAll += $order['total_amount'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id']) ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['status']) ?></td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                        <td><?= number_format($order['total_amount'], 0, ',', '.') ?>₫</td>
                        <td>
                            <a href="index.php?page=order_info&order_id=<?= $order['id'] ?>">
                                Xem chi tiết
                            </a>
                        </td>
                        <td>
                            <?php if ($order['status'] === 'Chờ xác nhận'): ?>
                                <form method="POST" action="index.php?page=cancel_order" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <button type="submit" class="btn-cancel">Hủy đơn hàng</button>
                                </form>
                            <?php else: ?>
                                <span style="color: gray;">Đơn hàng đã được xác nhận</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <!-- Dòng hiển thị tổng -->
                <tr>
                    <td colspan="4" style="text-align: right; font-weight: bold;">
                        Tổng cộng:
                    </td>
                    <td style="font-weight: bold;">
                        <?= number_format($totalAll, 0, ',', '.') ?>₫
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
</div>

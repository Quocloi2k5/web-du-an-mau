<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
global $conn;

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

$user_id = $_SESSION['user']['id'];
$order_id = intval($_GET['order_id'] ?? 0);
if ($order_id <= 0) {
    echo $lang['invalid_order'];
    exit;
}

// Kiểm tra đơn hàng có thuộc user hiện tại không
$sqlCheck = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
if (!$stmtCheck) {
    die("SQL error: " . $conn->error);
}
$stmtCheck->bind_param("ii", $order_id, $user_id);
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();

if ($resCheck->num_rows === 0) {
    echo 'đơn hàng không tìm thấy hoặc không được ủy quyền';
    exit;
}

$order = $resCheck->fetch_assoc();

$sqlItems = "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
$stmtItems = $conn->prepare($sqlItems);
if (!$stmtItems) {
    die("SQL error (order items): " . $conn->error);
}
$stmtItems->bind_param("i", $order_id);
$stmtItems->execute();
$items = $stmtItems->get_result();
?> 

<div class="orderInfo">
    <h2>Chi tiết đơn hàng #<?= htmlspecialchars($order['id']) ?></h2>
    <p><strong>Tên khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['customer_address']) ?></p>
    <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
    <p><strong>Trạng thái đơn hàng:</strong> <?= htmlspecialchars($order['status']) ?></p>
    <p><strong>Ngày đặt hàng:</strong> <?= htmlspecialchars($order['created_at']) ?></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Tên sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá sản phẩm</th>
            <th>Thành tiền</th>
        </tr>
        <?php
        $total = 0;
        while ($item = $items->fetch_assoc()) {
            $subtotal = $item['quantity'] * $item['price'];
            $total += $subtotal;
            echo "<tr>
                    <td>" . htmlspecialchars($item['name']) . "</td>
                    <td>" . htmlspecialchars($item['quantity']) . "</td>
                    <td>" . number_format($item['price'], 0, ',', '.') . "₫</td>
                    <td>" . number_format($subtotal, 0, ',', '.') . "₫</td>
                </tr>";
        }
        ?>
        <tr style="font-weight:bold; background:#f0f0f0;">
            <td colspan="3">Tổng tiền: </td>
            <td><?= number_format($total, 0, ',', '.') ?>₫</td>
        </tr>
    </table>

    <p><a href="index.php?page=orders_list">← Quay lại danh sách đơn hàng</a></p>
</div>

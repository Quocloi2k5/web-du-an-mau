<h2>Quản lý đơn hàng</h2>
<table class="admin-order" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['id']) ?></td>
                <td>
                    <?= htmlspecialchars($order['customer_name']) ?>
                    <ul style="padding-left: 20px; font-size: 14px;">
                        <?php foreach ($order['items'] as $item): ?>
                            <?= htmlspecialchars($item['name']) ?> x <?= htmlspecialchars($item['quantity']) ?> = <?= number_format($item['subtotal'], 0, ',', '.') ?> đ
                        <?php endforeach; ?>
                    </ul>
                </td>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
                <td><?= htmlspecialchars($order['status']) ?></td>
                <td>
                    <?php if ($order['status'] === 'Chờ xác nhận'): ?>
                        <a href="?page=admin-orders&action=confirm&id=<?= $order['id'] ?>">Xác nhận</a> |
                        <a href="?page=admin-orders&action=cancel&id=<?= $order['id'] ?>" onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">Hủy</a> |
                    <?php elseif ($order['status'] === 'Đã xác nhận'): ?>
                        <span style="color: gray;">Đã xác nhận</span> |
                    <?php elseif ($order['status'] === 'Đã hủy'): ?>
                        <span style="color: gray;">Đã hủy</span> |
                    <?php endif; ?>
                    <a href="?page=admin-orders&action=delete&id=<?= $order['id'] ?>" onclick="return confirm('Bạn chắc chắn muốn xóa đơn hàng này?')">Xóa</a>
                    <br><strong>Tổng:</strong> <?= number_format($order['total'], 0, ',', '.') ?> đ
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

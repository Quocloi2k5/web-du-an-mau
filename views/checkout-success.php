<div class="checkout-success">
    <h2>🎉 <?= $lang['order_success'] ?? 'Đặt hàng thành công!' ?></h2>
    <p><?= $lang['thank_you_order'] ?? 'Cảm ơn bạn đã mua hàng. Thông tin đơn hàng của bạn:' ?></p>

    <ul>
        <li><strong>👤 <?= $lang['fullname'] ?? 'Họ tên' ?>:</strong> <?= htmlspecialchars($order['fullname']) ?></li>
        <li><strong>📞 <?= $lang['phone'] ?? 'Số điện thoại' ?>:</strong> <?= htmlspecialchars($order['phone']) ?></li>
        <li><strong>🏠 <?= $lang['address'] ?? 'Địa chỉ' ?>:</strong> <?= htmlspecialchars($order['address']) ?></li>
        <li><strong>💰 <?= $lang['total'] ?? 'Tổng tiền' ?>:</strong> <?= number_format($order['total'], 0, ',', '.') ?>₫</li>
    </ul>
</div>
<p><a href="index.php?page=orders_list">← <?= $lang['view_order'] ?? 'xem đơn hàng' ?></a></p>
<p><a href="index.php?page=home"><?= $lang['back_home'] ?? 'trang chủ' ?></a></p>
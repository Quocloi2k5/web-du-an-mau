<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$name = $_SESSION['user']['name'] ?? '';
$address = $_SESSION['user']['address'] ?? '';
$phone = $_SESSION['user']['phone'] ?? '';
?>

<div class="checkout-container">
    <h2 class="checkout-title">🧾 <?= $lang['checkout_info'] ?? 'Thông tin đặt hàng' ?></h2>

    <form method="POST" action="index.php?page=process_checkout" class="checkout-form" novalidate>
        <label for="name"><?= $lang['fullname'] ?? 'Họ tên' ?>:</label>
        <input
            type="text"
            name="name"
            id="name"
            required
            minlength="2"
            maxlength="100"
            value="<?= htmlspecialchars($name) ?>"
            placeholder="Nhập họ tên đầy đủ"
        >

        <label for="address"><?= $lang['address'] ?? 'Địa chỉ giao hàng' ?>:</label>
        <input
            type="text"
            name="address"
            id="address"
            required
            placeholder="VD: 123 Đường ABC, Quận 1"
            value="<?= htmlspecialchars($address) ?>"
        >

        <label for="phone"><?= $lang['phone'] ?? 'Số điện thoại' ?>:</label>
        <input
            type="tel"
            name="phone"
            id="phone"
            pattern="[0-9+\-\s]{7,15}"
            required
            value="<?= htmlspecialchars($phone) ?>"
            placeholder="VD: 0123456789"
        >

        <div class="checkout-btn-wrap">
            <button type="submit">
                ✅ <?= $lang['confirm_order'] ?? 'Xác nhận đặt hàng' ?>
            </button>
        </div>
    </form>

    <div style="height: 30px"></div>

    <a href="index.php?page=cart" class="checkout-back">⬅️ <?= $lang['back_cart'] ?? 'Quay lại giỏ hàng' ?></a>
</div>

<script>
// Hàm cập nhật số lượng giỏ hàng
function updateCartCount() {
    fetch('cart_count.php')
        .then(res => res.text())
        .then(count => {
            document.querySelector('.cart-float-btn .cart-count').textContent = count;
        });
}
updateCartCount();
// setInterval(updateCartCount, 10000);
</script>

<!-- Banner Noel Sale -->


<!-- Nút giỏ hàng nổi dưới góc phải -->
<a href="?page=cart" class="cart-float-btn" title="<?= $lang['view_cart'] ?? 'Xem giỏ hàng' ?>">
    🛒 <span class="cart-count">0</span>
</a>
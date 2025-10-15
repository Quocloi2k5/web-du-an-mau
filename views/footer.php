<footer class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">
                <h6><?= $lang['contact_info'] ?? 'Thông tin liên hệ' ?></h6>
                <ul>
                    <li><?= $lang['address_footer'] ?? '116 Nguyễn Huy Tưởng, Hoà An, Liên Chiểu, Đà Nẵng' ?></li>
                    <li><?= $lang['hotline'] ?? 'Hotline' ?>: 0123-456-789</li>
                </ul>
            </div>
            <div class="footer-col">
                <h6><?= $lang['policy'] ?? 'Chính sách' ?></h6>
                <ul>
                    <li><a href="#"><?= $lang['guide_buy'] ?? 'Hướng dẫn mua hàng' ?></a></li>
                    <li><a href="#"><?= $lang['payment_policy'] ?? 'Chính sách thanh toán' ?></a></li>
                    <li><a href="#"><?= $lang['warranty_policy'] ?? 'Chính sách bảo hành' ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h6><?= $lang['category'] ?? 'Danh mục' ?></h6>
                <ul>
                    <li><a href="#"><?= $lang['bed'] ?? 'Giường ngủ' ?></a></li>
                    <li><a href="#"><?= $lang['closet'] ?? 'Tủ đồ' ?></a></li>
                    <li><a href="#"><?= $lang['dressing_table'] ?? 'Bàn trang điểm' ?></a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h6><?= $lang['partner'] ?? 'Đối tác' ?></h6>
                <ul>
                    <li><a href="#"><?= $lang['distributor'] ?? 'Đại lý phân phối' ?></a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 <?= $lang['footer_copyright'] ?? 'Nội Thất Online. All rights reserved.' ?>
        </div>
    </div>
</footer>
</body>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggle-theme');
    const icon = document.getElementById('theme-icon');
    // Khởi động từ localStorage
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        icon.className = 'bi bi-moon-fill';
    } else {
        icon.className = 'bi bi-brightness-high-fill';
    }
    // Khi nhấn nút
    toggleBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-theme');
        const isDark = document.body.classList.contains('dark-theme');
        icon.className = isDark ? 'bi bi-moon-fill' : 'bi bi-brightness-high-fill';
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>
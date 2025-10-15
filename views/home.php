<!-- Banner -->
<div id="mainBanner" class="carousel slide custom-banner-carousel" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="views/admin/public/banner/banner1.png" class="d-block w-100" alt="Banner 1">
        </div>
        <div class="carousel-item">
            <img src="views/admin/public/banner/banner2.png" class="d-block w-100" alt="Banner 2">
        </div>
        <div class="carousel-item">
            <img src="views/admin/public/banner/banner3.png" class="d-block w-100" alt="Banner 3">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainBanner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden"><?= $lang['prev'] ?? 'Trước' ?></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainBanner" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden"><?= $lang['next'] ?? 'Tiếp' ?></span>
    </button>
</div>

<!-- TOP SẢN PHẨM BÁN CHẠY NHẤT (ngẫu nhiên 3 sản phẩm) -->
<div class="top-product-section" style="margin-top: -80px; position: relative; z-index: 2;">
    <div class="container">
        <div class="top-product-highlight p-4 mb-4 rounded-4 shadow-lg position-relative">
            <div class="container my-5">
                <div class="top-product-highlight p-4 mb-4 rounded-4 shadow-lg position-relative">
                    <h2 class="text-center mb-4" style="font-size:2.2rem; font-weight:900; color:#e53935; letter-spacing:2px; text-shadow:0 2px 8px #fff2;">
                        <span style="font-size:2.4rem; vertical-align:middle;">🔥</span>
                        <?= $lang['top_best_seller'] ?? 'TOP SẢN PHẨM BÁN CHẠY NHẤT!' ?>
                        <span style="font-size:2.4rem; vertical-align:middle;">🔥</span>
                    </h2>
                    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center w-100">
                        <?php foreach ($top_products as $product): ?>
                            <div class="col-12 col-md-6 col-lg-4 d-flex justify-content-center">
                                <div class="card product-card shadow border-3 border-danger h-100 position-relative overflow-hidden mx-auto" style="min-width:270px; max-width:370px; width:100%; transition:transform 0.3s,box-shadow 0.3s;">
                                    <div class="ribbon bg-danger text-white position-absolute px-3 py-1" style="top:12px; left:-24px; transform:rotate(-20deg); font-weight:bold; font-size:1rem; z-index:2;">
                                        <?= $lang['best_seller'] ?? 'Best Seller' ?>
                                    </div>
                                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="card-img-top product-image" style="height:100%; object-fit:cover; border-radius:12px 12px 0 0;">
                                    <div class="card-body text-center">
                                        <h5 class="card-title fw-bold mb-2" style="color:#d32f2f;"><?= htmlspecialchars($product['name']) ?></h5>
                                        <div class="product-price mb-2 fw-bold" style="color:#388e3c; font-size:1.2rem;">
                                            <?= number_format($product['price'], 0, '', ',') ?> VNĐ
                                        </div>
                                        <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-danger btn-sm px-4 fw-bold shadow"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="category-section" class="container mt-5 product-category-section">
<!-- Danh mục sản phẩm -->
    <div class="container mt-5 product-category-section">
        <h2 class="section-title custom-section-title text-center"><?= $lang['product_category'] ?? 'Danh mục sản phẩm' ?></h2>
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3 justify-content-center">
            <?php foreach ($category_list as $cat_id => $cat): ?>
                <div class="col d-flex justify-content-center">
                    <a href="?page=allproduct&category_id=<?= $cat_id ?>#searchResult"
                    class="category-card custom-category-card text-decoration-none text-dark<?= ($category_id == $cat_id ? ' fw-bold text-primary' : '') ?>"
                    style="display: flex; flex-direction: column; align-items: center;">
                        <?php if (!empty($cat['image'])): ?>
                            <img src="views/admin/<?= htmlspecialchars($cat['image']) ?>"
                                alt="<?= htmlspecialchars($cat['name'] ?? $cat['category_name']) ?>"
                                style="width:100px; height:100px; object-fit:cover; display:block; margin-bottom:8px;">
                        <?php endif; ?>
                        <p style="margin-bottom:0;"><?= htmlspecialchars($cat['name'] ?? $cat['category_name']) ?></p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="category_filter"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const catId = this.value;
        const search = document.querySelector('input[name="search"]').value;
        fetch(`views/ajax_products.php?category_id=${catId}&search=${encodeURIComponent(search)}`)
            .then(res => res.text())
            .then(html => {
                document.getElementById('searchResult').innerHTML = html;
                // Đóng dropdown sau khi chọn
                document.getElementById('filterDropdown').click();
            });
    });
});
</script>
<!-- Banner SALE nâng cao -->
<div class="container mt-5 position-relative">
    <div class="p-5 bg-danger text-white rounded-4 shadow-lg text-center position-relative overflow-hidden" style="isolation: isolate;">
        <h2 class="display-5 fw-bold text-uppercase shimmer-text mb-3">🔥 <?= $lang['big_sale'] ?? 'BIG SALE THÁNG NÀY!' ?> 🔥</h2>
        <p class="lead fs-5 mb-4"><?= $lang['limited_offer'] ?? 'Ưu đãi có hạn - Mua ngay kẻo lỡ!' ?></p>

        <!-- Countdown -->
        <div id="countdown" class="fs-4 fw-bold mb-3"></div>

        <!-- Nút CTA -->
        <a href="#sale-products" class="btn btn-warning fw-bold px-4 py-2 fs-5 shadow">🛒 Mua ngay </a>
    </div>
</div>
<!-- Danh sách sản phẩm đang giảm giá -->
<div id="sale-products" class="container mt-5">
    <div class="row row-cols-1 row-cols-md-5 g-4 justify-content-center">
        <?php foreach ($featured_products as $product): ?>
            <div class="col">
                <div class="card shadow border-warning h-100">
                    <div class="discount-badge">-25%</div>
                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="height:240px;">
                    <div class="card-body text-center">
                        <h5 class="card-title text-warning">
                            <?php
                            $desc = strip_tags($product['name']);
                            echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                            ?>
                        </h5>
                        <p class="text-decoration-line-through" style="color:#388e3c;"><?= number_format($product['price'], 0, '', ',') ?> VNĐ</p>
                        <p class="text-danger fw-bold">
                            <?= number_format($product['price'] * 0.75, 0, '', ',') ?> VNĐ
                        </p>
                        <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-warning btn-sm"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Banner Mặt hàng tin dùng -->
<div class="container mt-5 position-relative">
    <div class="p-5 bg-primary text-white rounded-4 shadow-lg text-center position-relative overflow-hidden" style="isolation: isolate; height: 300px;">
        <h2 class="display-5 fw-bold text-uppercase trusted-glow mb-3">⭐ <?= $lang['trusted_products'] ?? 'MẶT HÀNG TIN DÙNG' ?> ⭐</h2>
        <p class="lead fs-5 mb-4"><?= $lang['recommended_by_customers'] ?? 'Được người dùng đánh giá cao & lựa chọn nhiều nhất!' ?></p>

        <!-- Nút CTA -->
        <a href="#trusted-section" class="btn btn-warning fw-bold px-4 py-2 fs-5 shadow">✨ Khám phá ngay </a>
    </div>
</div>

<!-- PHẦN HIỂN THỊ MẶT HÀNG TIN DÙNG -->
<div id="trusted-section" class="container mt-5 trusted-background text-white rounded-4 shadow-lg">
    <h2 class="text-center text-home mb-4 fw-bold text-uppercase">🔥 Mặt hàng được tin dùng</h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        <?php foreach ($trusted_products as $product): ?>
            <div class="col">
                <div class="card shadow border-info h-100">
                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">
                            <?php
                            $desc = strip_tags($product['name']);
                            echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                            ?>
                        </h5>
                        <p class="small">
                            <?php
                            $desc = strip_tags($product['description']); // loại bỏ thẻ HTML
                            echo htmlspecialchars(mb_strlen($desc) > 80 ? mb_substr($desc, 0, 80) . '...' : $desc);
                            ?>
                        </p>
                        <p class="card-text text-success fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</p>
                        <!-- Đánh giá -->
                        <div class="text-warning mb-2">
                            <?php
                            $rating = rand(4, 5);
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '⭐' : '☆';
                            }
                            ?>
                            <span class=" fs-6">(<?= rand(25, 150) ?> đánh giá)</span>
                        </div>
                        <!-- Nút thêm vào giỏ -->
                        <?php if (isset($product['status']) && $product['status'] === 'Còn hàng'): ?>
                            <form method="POST" action="?page=cart">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                                <label><?= $lang['quantity'] ?? 'Số lượng' ?>:
                                    <input type="number" name="quantity" value="1" min="1" required style="width: 60px;">
                                </label>
                                <button class="btn btn-sm btn-success fw-bold shadow" type="submit" name="add_to_cart"><?= $lang['add_to_cart'] ?? 'Thêm vào giỏ' ?></button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-danger mt-3"><?= $lang['out_of_stock'] ?? 'Sản phẩm này hiện đã hết hàng!' ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <!-- Tổng kết -->
    <div class="text-center mt-4">
        <p class="text-white-50">🔎 Hiện có <strong><?= count($trusted_products) ?></strong> sản phẩm được nhiều người tin dùng</p>
    </div>
</div>

<!-- Banner Áo -->
<div class="container mt-5 position-relative">
    <div class="p-5 bg-dark text-white rounded-4 shadow-lg text-center position-relative overflow-hidden">
        <h2 class="display-5 fw-bold text-uppercase"><?= $lang['featured_table'] ?? 'SẢN PHẨM NỔI BẬT' ?></h2>
        <p class="lead fs-5 mb-4"><?= $lang['table_slogan'] ?? '🧥 Chiếc áo được thiết kế với sự sáng tạo và sự tiện lợi nhất' ?></p>
        <p class="lead fs-5 mb-4"><?= $lang['table_slogan2'] ?? 'Giá cả hợp lý, chất liệu cao cấp, độ bền cao, độ sang trọng' ?></p>
        <p class="lead fs-5 mb-4"><?= $lang['table_slogan3'] ?? 'Sản phẩm được nhiều người lựa chọn và đánh giá cao' ?></p>
        <p class="lead fs-5 mb-4"><?= $lang['table_slogan4'] ?? 'Ngoài ra, sản phẩm còn được bảo hành 12 tháng' ?></p>
        <a href="#table-section" class="btn btn-warning fw-bold px-4 py-2 fs-5 shadow"><?= $lang['explore_now'] ?? 'Khám phá ngay' ?></a>
    </div>
</div>

<!-- Danh sách áo -->
<div id="table-section" class="container mt-4 trusted-background text-white rounded-4 shadow-lg">
    <h2 class="text-center text-home mb-4 fw-bold text-uppercase">🧥 Lựa chọn chiếc áo phù hợp phong cách của bạn! 🧥</h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        <?php foreach ($table_products as $product): ?>
            <div class="col">
                <div class="card shadow border-info h-100">
                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">
                            <?php
                            $desc = strip_tags($product['name']);
                            echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                            ?>
                        </h5>
                        <p class="small">
                            <?php
                            $desc = strip_tags($product['description']);
                            echo htmlspecialchars(mb_strlen($desc) > 80 ? mb_substr($desc, 0, 80) . '...' : $desc);
                            ?>
                        </p>
                        <p class="card-text text-success fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</p>

                        <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-danger btn-sm px-4 fw-bold shadow"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Danh sách Mũ -->
<div id="chair-section" class="container mt-5 trusted-background text-white rounded-4 shadow-lg">
    <h2 class="text-center text-home mb-4 fw-bold text-uppercase">🧢 Mũ đẹp chất lượng, chất liệu cao cấp, độ sang trọng! 🧢</h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        <?php foreach ($chair_products as $product): ?>
            <div class="col">
                <div class="card shadow border-info h-100">
                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">
                            <?php
                            $desc = strip_tags($product['name']);
                            echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                            ?>
                        </h5>
                        <p class=" small">
                            <?php
                            $desc = strip_tags($product['description']);
                            echo htmlspecialchars(mb_strlen($desc) > 80 ? mb_substr($desc, 0, 80) . '...' : $desc);
                            ?>
                        </p>
                        <p class="card-text text-success fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</p>
                        <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-danger btn-sm px-4 fw-bold shadow"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Danh sách Giày -->
<div id="cabinet-section" class="container mt-5 trusted-background text-white rounded-4 shadow-lg">
    <h2 class="text-center text-home mb-4 fw-bold text-uppercase">👟 Giày phong cách oách xà lách! 👟</h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3">
        <?php foreach ($cabinet_products as $product): ?>
            <div class="col">
                <div class="card shadow border-info h-100">
                    <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">
                            <?php
                            $desc = strip_tags($product['name']);
                            echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                            ?>
                        </h5>
                        <p class=" small">
                            <?php
                            $desc = strip_tags($product['description']);
                            echo htmlspecialchars(mb_strlen($desc) > 80 ? mb_substr($desc, 0, 80) . '...' : $desc);
                            ?>
                        </p>
                        <p class="card-text text-success fw-bold"><?= number_format($product['price'], 0, ',', '.') ?>₫</p>
                        <a href="?page=product&id=<?= $product['id'] ?>" class="btn btn-danger btn-sm px-4 fw-bold shadow"><?= $lang['view_detail'] ?? 'Xem chi tiết' ?></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="promotion-container">
    <div class="text"></div>
    <h2>Ưu đãi thanh toán:</h2>
    <div class="banner-list">
        <img src="https://onlinebank.com.vn/wp-content/uploads/2021/07/Uu-Dai-Cho-Chu-The-Nam-A-khi-mua-sam-tai-Tiki.jpg" alt="Ưu đãi Nam Á Bank">
        <img src="https://th.bing.com/th/id/OIP.FftrUVE-Bu-5dQ3gJeuGbAHaFh?r=0&rs=1&pid=ImgDetMain" alt="Ưu đãi ZaloPay">
        <img src="https://th.bing.com/th/id/OIP.3OZyQ9-UOglo7Il5hi823wHaEc?r=0&rs=1&pid=ImgDetMain" alt="Ưu đãi MoMo">
    </div>

    <div class="benefit-list">
    <div class="benefit-item">
        <img src="https://th.bing.com/th/id/OIP.u2MGf_3ckOKMlPB977QVPwHaHa?r=0&rs=1&pid=ImgDetMain" alt="">
        <h4>Thương hiệu đảm bảo</h4>
        <p>Nhập khẩu, bảo hành chính hãng</p>
    </div>
    <div class="benefit-item">
        <img src="https://th.bing.com/th/id/OIP.OjxlMSfy4cQPBW4Eh0DgJAHaHa?r=0&rs=1&pid=ImgDetMain" alt="">
        <h4>Đổi trả dễ dàng</h4>
        <p>Theo chính sách đổi trả tại Quốc Lợi Nội Thất</p>
    </div>
    <div class="benefit-item">
        <img src="https://baobihuuco.com/wp-content/uploads/2019/04/icon-giao-hang-toan-quoc.jpg" alt="">
        <h4>Giao hàng tận nơi</h4>
        <p>Tại 63 tỉnh thành</p>
    </div>
    <div class="benefit-item">
        <img src="https://th.bing.com/th/id/OIP.-4h_eFgOnrkkPORt9qDdjAHaHa?r=0&rs=1&pid=ImgDetMain" alt="">
        <h4>Sản phẩm chất lượng</h4>
        <p>Đảm bảo tương thích và độ bền cao</p>
    </div>
    </div>
</section>

<!-- Hiệu ứng tuyết rơi -->
<script>
(function snowEffect() {
    const snowContainer = document.createElement('div');
    snowContainer.style.position = 'fixed';
    snowContainer.style.left = 0;
    snowContainer.style.top = 0;
    snowContainer.style.width = '100vw';
    snowContainer.style.height = '100vh';
    snowContainer.style.pointerEvents = 'none';
    snowContainer.style.zIndex = 9999;
    document.body.appendChild(snowContainer);

    function createSnowFlake() {
        const snowFlake = document.createElement('div');
        snowFlake.innerHTML = '❄️';
        snowFlake.style.position = 'absolute';
        snowFlake.style.left = Math.random() * 100 + 'vw';
        snowFlake.style.top = '-2em';
        snowFlake.style.fontSize = (Math.random() * 16 + 16) + 'px';
        snowFlake.style.opacity = Math.random() * 0.5 + 0.5;
        snowFlake.style.transition = 'top 4s linear, left 4s linear, opacity 4s linear';
        snowContainer.appendChild(snowFlake);

        setTimeout(() => {
            snowFlake.style.top = '100vh';
            snowFlake.style.left = (parseFloat(snowFlake.style.left) + (Math.random() * 40 - 20)) + 'vw';
            snowFlake.style.opacity = 0.2;
        }, 10);

        setTimeout(() => {
            snowFlake.remove();
        }, 4000);
    }

    setInterval(createSnowFlake, 250);
})();
</script>
<script>
// Countdown đến cuối tháng
function updateCountdown() {
    const end = new Date();
    end.setMonth(end.getMonth() + 1);
    end.setDate(0); // Ngày cuối tháng
    end.setHours(23, 59, 59, 999);

    const now = new Date();
    const distance = end - now;

    if (distance < 0) {
        document.getElementById("countdown").textContent = "⏰ Hết hạn khuyến mãi!";
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hrs = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const mins = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const secs = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("countdown").textContent =
        `⏳ Còn lại: ${days} ngày ${hrs} giờ ${mins} phút ${secs} giây`;
}
setInterval(updateCountdown, 1000);
updateCountdown();
</script>
<div class="shop-info container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="https://media.giphy.com/media/8Ry7iAVwKBQpG/giphy.gif" alt="Shop Image" class="img-fluid rounded-4 shadow-lg border border-3 border-warning shop-info-img" style="max-height:400px; object-fit:cover;">
        </div>
        <div class="col-lg-6 text-center text-lg-start">
            <h1 class="display-4 fw-bold mb-3 shop-info-title">🏆 <?= $lang['shop_title'] ?? 'CỬA HÀNG QUỐC LỢI' ?> 🏆</h1>
            <p class="lead mb-4 shop-info-desc">
                <?= $lang['shop_intro'] ?? 'Chuyên cung cấp các sản phẩm chất lượng, giá tốt nhất thị trường.<br>Đội ngũ tư vấn tận tâm, giao hàng siêu tốc, hậu mãi tuyệt vời!' ?>
            </p>
            <ul class="list-unstyled fs-5 mb-4">
                <li><i class="fa fa-check-circle text-success me-2"></i><?= $lang['shop_benefit1'] ?? '100% sản phẩm chính hãng' ?></li>
                <li><i class="fa fa-check-circle text-success me-2"></i><?= $lang['shop_benefit2'] ?? 'Bảo hành đổi trả dễ dàng' ?></li>
                <li><i class="fa fa-check-circle text-success me-2"></i><?= $lang['shop_benefit3'] ?? 'Miễn phí giao hàng toàn quốc' ?></li>
                <li><i class="fa fa-check-circle text-success me-2"></i><?= $lang['shop_benefit4'] ?? 'Hỗ trợ 24/7' ?></li>
            </ul>
            <a href="?page=cart" class="btn btn-danger btn-lg px-5 fw-bold shadow shop-info-btn"><?= $lang['buy_now'] ?? 'Mua ngay' ?></a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 text-center shop-info-card">
                <div class="card-body">
                    <i class="fa fa-truck fa-3x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold"><?= $lang['fast_delivery'] ?? 'Giao hàng siêu tốc' ?></h5>
                    <p class="card-text"><?= $lang['fast_delivery_desc'] ?? 'Đặt hàng hôm nay, nhận hàng ngay trong ngày tại nội thành và 2-3 ngày toàn quốc.' ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 text-center shop-info-card">
                <div class="card-body">
                    <i class="fa fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5 class="card-title fw-bold"><?= $lang['warranty'] ?? 'Bảo hành uy tín' ?></h5>
                    <p class="card-text"><?= $lang['warranty_desc'] ?? 'Cam kết bảo hành chính hãng, đổi trả miễn phí trong 7 ngày nếu sản phẩm lỗi.' ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-lg h-100 text-center shop-info-card">
                <div class="card-body">
                    <i class="fa fa-headset fa-3x text-warning mb-3"></i>
                    <h5 class="card-title fw-bold"><?= $lang['support'] ?? 'Hỗ trợ tận tâm' ?></h5>
                    <p class="card-text"><?= $lang['support_desc'] ?? 'Đội ngũ CSKH luôn sẵn sàng giải đáp mọi thắc mắc của bạn 24/7 qua hotline, chat, email.' ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 shop-info-thank">
        <h2 class="fw-bold mb-3 text-magin-top shop-info-title"><?= $lang['thank_you'] ?? 'Cảm ơn quý khách đã tin tưởng và ủng hộ!' ?></h2>
        <img src="https://khoinguonsangtao.vn/wp-content/uploads/2022/08/hinh-anh-dong-cam-on-de-thuong.gif" alt="Thank you" style="width:180px;">
        <p class="mt-3 fs-5"><?= $lang['thank_you_desc'] ?? 'Chúng tôi luôn nỗ lực mang đến trải nghiệm mua sắm tuyệt vời nhất cho bạn!' ?></p>
    </div>
    <div class="shop-info-contact">
        <h2 class="fw-bold text-center text-magin-top mb-4 shop-info-contact-title"><?= $lang['about_us'] ?? 'Về chúng tôi' ?></h2>
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <ul class="fs-5">
                    <li><b><?= $lang['address'] ?? 'Địa chỉ' ?>:</b> 116 Nguyễn Huy Tưởng, Hoà An, Liên Chiểu, Đà Nẵng</li>
                    <li><b><?= $lang['hotline'] ?? 'Hotline' ?>:</b> <a href="tel:0909123456" class="text-danger fw-bold">0909 123 456</a></li>
                    <li><b>Email:</b> <a href="mailto:quocloishop@gmail.com" class="text-primary">quocloishop@gmail.com</a></li>
                    <li><b>Facebook:</b> <a href="https://facebook.com/quocloishop" target="_blank" class="text-primary">facebook.com/quocloishop</a></li>
                    <li><b><?= $lang['open_hour'] ?? 'Giờ mở cửa' ?>:</b> 8:00 - 21:00 (T2 - CN)</li>
                </ul>
            </div>
            <div class="col-md-6 text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" alt="Contact" style="width:120px;">
                <div class="mt-3">
                    <a href="tel:0909123456" class="btn btn-outline-danger btn-lg me-2 shop-info-btn"><i class="fa fa-phone"></i> <?= $lang['call_now'] ?? 'Gọi ngay' ?></a>
                    <a href="mailto:quocloishop@gmail.com" class="btn btn-outline-primary btn-lg"><i class="fa fa-envelope"></i> Email</a>
                </div>
            </div>
        </div>
    </div>
</div>
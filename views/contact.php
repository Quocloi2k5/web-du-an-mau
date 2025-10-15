<?php
// Xử lý gửi form và hiển thị thông báo
$contact_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Xử lý lưu hoặc gửi mail ở đây nếu muốn
    $contact_sent = true;
}
?>
<div class="container py-5 contact">
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            <h1 class="display-5 fw-bold contact-title mb-3"><?= $lang['contact_title'] ?? 'Liên hệ với chúng tôi' ?></h1>
            <p class="lead mb-4">
                <?= $lang['contact_intro'] ?? 'Nếu bạn có bất kỳ thắc mắc, góp ý hoặc cần hỗ trợ, hãy gửi thông tin cho chúng tôi.<br>Đội ngũ CSKH sẽ phản hồi bạn trong thời gian sớm nhất!' ?>
            </p>
            <?php if ($contact_sent): ?>
                <div class="alert alert-success contact-alert mt-3 fw-bold">
                    <i class="fa fa-check-circle me-2"></i>
                    <?= $lang['contact_sent'] ?? 'Cảm ơn bạn! Thông tin liên hệ đã được gửi.' ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="row g-5">
        <div class="col-md-6">
            <form class="contact-form p-4 rounded-4 shadow" method="post" action="">
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold"><?= $lang['fullname'] ?? 'Họ và tên' ?></label>
                    <input type="text" class="form-control contact-input" id="name" name="name" required placeholder="<?= $lang['fullname_placeholder'] ?? 'Nhập họ tên của bạn' ?>">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input type="email" class="form-control contact-input" id="email" name="email" required placeholder="<?= $lang['email_placeholder'] ?? 'Nhập email' ?>">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label fw-bold"><?= $lang['message'] ?? 'Nội dung' ?></label>
                    <textarea class="form-control contact-input" id="message" name="message" rows="5" required placeholder="<?= $lang['message_placeholder'] ?? 'Nhập nội dung liên hệ' ?>"></textarea>
                </div>
                <button type="submit" class="btn contact-btn px-4 fw-bold">
                    <i class="fa fa-paper-plane me-1"></i> <?= $lang['send_contact'] ?? 'Gửi liên hệ' ?>
                </button>
            </form>
        </div>
        <div class="col-md-6">
            <div class="contact-info-box p-4 rounded-4 shadow h-100">
                <h5 class="fw-bold mb-3"><?= $lang['contact_info'] ?? 'Thông tin liên hệ' ?></h5>
                <ul class="list-unstyled fs-5 mb-4">
                    <li><i class="fa fa-map-marker-alt contact-icon me-2"></i>116 Nguyễn Huy Tưởng, Hoà An, Liên Chiểu, Đà Nẵng</li>
                    <li><i class="fa fa-phone contact-icon me-2"></i>0123-456-789</li>
                    <li><i class="fa fa-envelope contact-icon me-2"></i>Elephantstoreonline@gmail.com</li>
                    <li><i class="fa fa-facebook contact-icon me-2"></i><a href="https://facebook.com/noithatonline" target="_blank">facebook.com/noithatonline</a></li>
                </ul>
                <div class="ratio ratio-16x9 rounded-4 overflow-hidden">
                    <iframe src="https://www.google.com/maps?q=116+Nguyễn+Huy+Tưởng,+Đà+Nẵng&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] === 'en' ? 'en' : 'vi';

    // Xóa lang khỏi query string, giữ lại các tham số khác
    $params = $_GET;
    unset($params['lang']);
    $query = http_build_query($params);
    $redirect = strtok($_SERVER["REQUEST_URI"], '?');
    if ($query) {
        $redirect .= '?' . $query;
    }
    header("Location: $redirect");
    exit;
}
?>
<?php
// Hàm tạo link giữ lại các tham số khác ngoài lang
function lang_link($lang_code) {
    $params = $_GET;
    $params['lang'] = $lang_code;
    return strtok($_SERVER["REQUEST_URI"], '?') . '?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng Quốc Lợi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="public/css/account-info.css">
    <link rel="stylesheet" href="public/css/cart.css">
    <link rel="stylesheet" href="public/css/category.css">
    <link rel="stylesheet" href="public/css/checkoutsuccess.css">
    <link rel="stylesheet" href="public/css/checkout.css">
    <link rel="stylesheet" href="public/css/detail.css">
    <link rel="stylesheet" href="public/css/footer.css">
    <link rel="stylesheet" href="public/css/header.css">
    <link rel="stylesheet" href="public/css/home.css">
    <link rel="stylesheet" href="public/css/login.css">
    <link rel="stylesheet" href="public/css/banner.css">
    <link rel="stylesheet" href="public/css/register.css">
    <link rel="stylesheet" href="public/css/nav.css">
    <link rel="stylesheet" href="public/css/changepassword.css">
    <link rel="stylesheet" href="public/css/order_info.css">
    <link rel="stylesheet" href="public/css/order_list.css">
    <link rel="stylesheet" href="public/css/allproduct.css">
    <link rel="stylesheet" href="public/css/forgot-reset.css">
    <link rel="stylesheet" href="public/css/info-shop.css">




</head>
<body>
    <div class="header">
        <nav class="navbar navbar-expand-lg navbar-light main-header-nav">
            <div class="container-header">
                <div>
                    <a class="logo" href="?page=home">
                        <img src="public/images/logo.png" alt="Logo" class="logo">
                    </a>
                </div>
                <div class="banner-left rainbow-text">
                    <h1><a href="?page=home">Cửa Hàng Elephant Store</a></h1>
                    <p class="banner-subtitle rainbow-static">Nơi mang đến cho bạn những sản phẩm chất lượng nhất</p>
                </div>
                <div class="collapse navbar-collapse" id="navbarContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
                    <ul class="navbar-nav ms-auto align-items-center gap-2">
                        <?php if (isset($_SESSION['user'])): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fa fa-user-circle me-1"></i>
                                    <span>👋 Xin chào, <?= htmlspecialchars($_SESSION['user']['username']) ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="index.php?page=account-info"><i class="fa fa-user-gear me-2"></i><?= $lang['account_info'] ?? 'Thông tin tài khoản' ?></a></li>
                                    <li><a class="dropdown-item" href="index.php?page=change-password"><i class="fa fa-user-gear me-2"></i><?= $lang['change_password'] ?? 'Đổi mật khẩu'?></a></li>
                                    <li><a class="dropdown-item" href="index.php?page=logout"><i class="fa fa-sign-out-alt me-2"></i><?= $lang['logout'] ?? 'Đăng Xuất'?></a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=register"><i class="fa fa-user-plus me-1"></i><?= $lang['register'] ?? 'Đăng kí'?></a></li>
                            <li class="nav-item"><a class="nav-link" href="index.php?page=login"><i class="fa fa-sign-in-alt me-1"></i><?= $lang['login'] ?? 'Đăng Nhập'?></a></li>
                        <?php endif; ?>
                    </ul>
                    <button id="toggle-theme" class="btn btn-outline-secondary ms-3 d-flex align-items-center gap-2">
                        <i id="theme-icon" class="bi"></i>
                        <span id="theme-text"></span>
                    </button>
                </div>
            </div>
        </nav>
    </div>
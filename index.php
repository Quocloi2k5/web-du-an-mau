<?php
ob_start();
session_start();

require_once 'db.php';

// Load Controllers
require_once 'controllers/HomeController.php';
require_once 'controllers/AccountController.php';
require_once 'controllers/ProductController.php';
require_once 'controllers/CheckoutController.php';

// Load Models
require_once 'models/ProductModel.php';
require_once 'models/UserModel.php';
require_once 'models/HomeModel.php';
require_once 'models/CheckoutModel.php';

// ✅ Admin đăng nhập sai trang
if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin') {
    unset($_SESSION['user'], $_SESSION['role']);
    header('Location: index.php?page=login&reason=admin_logout');
    exit;
}

// Khởi tạo các Controller
$HomeController = new HomeController($conn);
$AccountController = new AccountController($conn);
$ProductController = new ProductController($conn);
$CheckoutController = new CheckoutController($conn);

if (!isset($_SESSION['user'])) {
    echo "<div style='padding: 15px; color: red; background-color: #fff3cd; border: 1px solid #ffeeba; margin: 10px;'>
        <strong>Thông báo:</strong> Bạn chưa đăng nhập. Vui lòng đăng nhập để tiếp tục.
    </div>";
}

include 'views/header.php';
include 'views/banner.php';
include 'views/nav.php';

function checkLogin() {
    return isset($_SESSION['user']);
}

function isUser() {
    return isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'user';
}

// Xử lý xóa tài khoản
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $AccountController->deleteAccount();
    exit;
}

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $HomeController->index();
        break;

    case 'login':
        $AccountController->handleLogin();
        break;

    case 'register':
        $AccountController->register();
        break;

    case 'logout':
        $AccountController->logout();
        break;

    case 'product':
    if (isset($_GET['id'])) {
        $ProductController->detail($_GET['id']);
    } else {
        $ProductController->index();
    }
    break;

    case 'cart':
        if (checkLogin() && isUser()) {
            $HomeController->cart();
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'account-info':
        if (checkLogin() && isUser()) {
            $HomeController->accountInfo();
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'checkout':
        if (checkLogin() && isUser()) {
            $CheckoutController->checkout();
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'process_checkout':
        if (checkLogin() && isUser()) {
            $CheckoutController->handleCheckout($_POST);
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'checkout-success':
        if (checkLogin() && isUser()) {
            $CheckoutController->checkoutSuccess();
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'orders_list':
        include 'views/orders_list.php';
        break;

    case 'order_info':
        include 'views/order_info.php';
        break;

    case 'cancel_order':
    require_once 'controllers/ProductController.php';
    $ProductController = new ProductController($conn);
    $ProductController->cancel_order($_POST['order_id'] ?? 0);
    break;

    case 'forgot-password':
        include 'views/forgot-password.php';
        break;

    case 'reset-password':
        include 'views/reset-password.php';
        break;

    case 'change-password':
        if (checkLogin()) {
            include 'views/change-password.php';
        } else {
            header('Location: ?page=login');
        }
        break;

    case 'contact':
        include 'views/contact.php';
        break;

    case 'shop-info':
        include 'views/info-shop.php';
        break;

    case 'category':
        include 'views/category.php';
        break;

    case 'allproduct':
        include 'views/allproduct.php';
        break;

    default:
        echo "<div style='padding:20px; color:red;'><h2>404 - Trang không tồn tại</h2></div>";
        break;
}

include 'views/footer.php';
ob_end_flush();

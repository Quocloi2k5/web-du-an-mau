<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class HomeController {
    private $productModel;
    private $categoryModel;

    public function __construct($conn) {
        $this->productModel = new ProductModel($conn);
        $this->categoryModel = new CategoryModel($conn);
    }

    public function index() {
        $category_id = $_GET['category_id'] ?? 0;

        // Lấy dữ liệu từ model
        $top_products = $this->productModel->getTopProducts();
        $featured_products = $this->productModel->getDiscountedProducts();
        $trusted_products = $this->productModel->getTrustedProducts($_GET['trusted_filter'] ?? 0);
        $category_list = $this->categoryModel->getAll();
        $table_products = $this->productModel->getByCategoryName('áo');
        $chair_products = $this->productModel->getByCategoryName('mũ');
        $cabinet_products = $this->productModel->getByCategoryName('giày');

        // Ngôn ngữ
        $lang_code = $_SESSION['lang'] ?? 'vi';
        $lang_path = __DIR__ . '/../lang/' . $lang_code . '.php';
        $lang = file_exists($lang_path) ? require $lang_path : [];

        // Truyền sang view
        include 'views/home.php';
    }

    public function accountInfo() {
        if (!isset($_SESSION['username'])) {
            header('Location: ?page=login');
            exit;
        }
        include 'views/account-info.php';
    }

    public function cart() {
        if (!isset($_SESSION['username'])) {
            header('Location: ?page=login');
            exit;
        }
        include 'views/cart.php';
    }
}


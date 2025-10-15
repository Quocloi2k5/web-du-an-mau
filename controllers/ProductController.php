<?php
require_once 'Models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct($conn) {
        $this->productModel = new ProductModel($conn);
    }

    public function index() {
        global $conn;

        // Dữ liệu từ model
        $top_products = $this->productModel->getTopProducts();
        $featured_products = $this->productModel->getDiscountedProducts();

        $filter_id = isset($_GET['trusted_filter']) ? intval($_GET['trusted_filter']) : 0;
        $trusted_products = $this->productModel->getTrustedProducts($filter_id);

        $table_products = $this->productModel->getByCategoryName('Bàn');
        $chair_products = $this->productModel->getByCategoryName('Ghế');
        $cabinet_products = $this->productModel->getByCategoryName('Tủ áo');

        // Lấy danh mục
        $category_list = [];
        $result = $conn->query("SELECT id, category_name, image FROM categories");
        while ($row = $result->fetch_assoc()) {
            $category_list[$row['id']] = [
                'name' => $row['category_name'],
                'image' => $row['image']
            ];
        }

        // Ngôn ngữ
        $lang_code = $_SESSION['lang'] ?? 'vi';
        $lang_path = __DIR__ . '/../lang/' . $lang_code . '.php';
        $lang = file_exists($lang_path) ? require $lang_path : [];

        $category_id = $_GET['category_id'] ?? 0;

        // Gửi sang view
        include 'views/home.php';
    }
    public function detail($id) {
        global $conn;

        $product = $this->productModel->getProductById($id);

        if ($product) {
            // Load ngôn ngữ
            $lang_code = $_SESSION['lang'] ?? 'vi';
            $lang_path = __DIR__ . '/../lang/' . $lang_code . '.php';
            $lang = file_exists($lang_path) ? require $lang_path : [];

            // Lấy tên danh mục từ category_id
            $category_name = $lang['not_updated'] ?? 'Chưa cập nhật';
            if (isset($product['category_id'])) {
                $stmt = $conn->prepare("SELECT category_name FROM categories WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("i", $product['category_id']);
                    $stmt->execute();
                    $stmt->bind_result($cat_name);
                    if ($stmt->fetch()) {
                        $category_name = $cat_name;
                    }
                    $stmt->close();
                }
            }

            include 'views/detail.php';
        } else {
            echo "<div style='padding: 20px; color: red;'><h2>Không tìm thấy sản phẩm</h2></div>";
        }
    }

    // Thêm sản phẩm vào giỏ
    public function addToCart($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $_SESSION['cart'][] = $product;
        }
        header('Location: ?page=cart');
        exit;
    }

    // Hủy đơn hàng
    public function cancel_order($orderId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
            $order_id = (int) $_POST['order_id'];
            $user_id = $_SESSION['user']['id'];

            $order = $this->productModel->getOrderByIdAndUser($order_id, $user_id);
            if (!$order) {
                echo "Không tìm thấy đơn hàng.";
                exit;
            }

            if ($order['status'] !== 'Chờ xác nhận') {
                echo "Đơn hàng đã được xác nhận hoặc xử lý, không thể hủy.";
                exit;
            }

            if ($this->productModel->cancelOrder($order_id, $user_id)) {
                header("Location: index.php?page=orders_list");
                exit;
            } else {
                echo "Không thể hủy đơn hàng.";
            }
        }
    }
}

?>

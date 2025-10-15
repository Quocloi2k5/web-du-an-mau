<?php
require_once __DIR__ . '/../Models/AdminProductModel.php';
require_once __DIR__ . '/../Models/CategoryModel.php';
require_once __DIR__ . '/../Models/AccountModel.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';

class AdminController {
    private $conn;
    private $model;
    private $categoryModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->model = new ProductModel($conn);
        $this->categoryModel = new CategoryModel($conn);
    }

    // ================= QUẢN LÝ SẢN PHẨM =================

    public function manage() {
        $order = $_GET['order'] ?? 'id';
        $dir = $_GET['dir'] ?? 'asc';
        $products = $this->model->getAll($order, $dir);
        $categories = $this->categoryModel->getAll(); // Dùng để hiển thị tên danh mục
        include 'views/products.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Xử lý ảnh upload
            $image = $_POST['old_image'] ?? '';
            if (!empty($_FILES['image']['name'])) {
                $uploadPath = 'public/uploads/' . uniqid() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
                $image = $uploadPath;
            }
            $_POST['image'] = $image;

            $this->model->add($_POST);
            header('Location: ?page=admin-manage-products');
            exit;
        } else {
            $categories = $this->categoryModel->getAll();
            include 'views/add-product.php';
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? 0;
        $product = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Giữ ảnh cũ nếu không chọn ảnh mới
            $imagePath = $_POST['old_image'] ?? $product['image'];
            if (!empty($_FILES['image']['name'])) {
                $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
                $target = 'public/uploads/' . $imageName;
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
                $imagePath = $target;
            }

            $_POST['image'] = $imagePath;

            $success = $this->model->update($id, $_POST);
            if ($success) {
                header('Location: ?page=admin-manage-products');
                exit;
            } else {
                echo "<p style='color: red;'>Cập nhật thất bại. Vui lòng kiểm tra lại dữ liệu!</p>";
            }
        } else {
            $categories = $this->categoryModel->getAll();
            include 'views/edit-product.php';
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? 0;
        $this->model->delete($id);
        header('Location: ?page=admin-manage-products');
        exit;
    }


    // ================= QUẢN LÝ ĐƠN HÀNG =================

    public function manageOrders() {
        // Sử dụng một truy vấn JOIN duy nhất để lấy tất cả dữ liệu cần thiết
        // Việc này hiệu quả hơn nhiều so với việc lặp qua từng đơn hàng để truy vấn lại
        $sql = "
            SELECT
                o.id AS order_id,
                o.customer_name,
                o.created_at,
                o.status,
                SUM(oi.price * oi.quantity) AS total_amount,
                GROUP_CONCAT(p.name, ' x ', oi.quantity, ' = ', (oi.price * oi.quantity) SEPARATOR '||') AS items_list
            FROM
                orders o
            INNER JOIN
                order_items oi ON o.id = oi.order_id
            INNER JOIN
                products p ON oi.product_id = p.id
            GROUP BY
                o.id, o.customer_name, o.created_at, o.status
            ORDER BY
                o.created_at DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $raw_orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $orders = [];
        foreach ($raw_orders as $row) {
            $order_id = $row['order_id'];

            // Phân tích chuỗi items_list thành mảng chi tiết sản phẩm
            $items_str = explode('||', $row['items_list']);
            $items = [];
            foreach ($items_str as $item_info) {
                $parts = explode(' = ', $item_info);
                $item_name_qty = explode(' x ', $parts[0]);
                
                $items[] = [
                    'name' => trim($item_name_qty[0]),
                    'quantity' => trim($item_name_qty[1]),
                    'subtotal' => trim($parts[1])
                ];
            }

            // Lưu dữ liệu vào mảng $orders
            $orders[$order_id] = [
                'id' => $row['order_id'],
                'customer_name' => $row['customer_name'],
                'created_at' => $row['created_at'],
                'status' => $row['status'],
                'total' => $row['total_amount'],
                'items' => $items
            ];
        }
        
        // Cuối cùng, hiển thị view
        include 'views/admin-orders.php';
    }

    public function confirmOrder($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Đã xác nhận' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: ?page=admin-orders');
        exit;
    }

    public function cancelOrder($id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Đã hủy' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: ?page=admin-orders');
        exit;
    }

    public function deleteOrder($id) {
        $stmt = $this->conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header('Location: ?page=admin-orders');
        exit;
    }

    // ================= QUẢN LÝ DANH MỤC =================

    public function manageCategories() {
        $categories = $this->categoryModel->getAll();
        $edit_category = null;

        if (isset($_GET['edit'])) {
            $edit_category = $this->categoryModel->getById($_GET['edit']);
        }

        include 'views/addcategories.php';
    }

    public function addCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['category_name'];
            $imagePath = '';

            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
                $newFileName = uniqid() . '.' . $ext;
                $imagePath = 'public/uploads/categories/' . $newFileName;
                move_uploaded_file($_FILES['image_file']['tmp_name'], $imagePath);
            }

            $this->categoryModel->add([
                'category_name' => $name,
                'image' => $imagePath
            ]);

            header('Location: ?page=admin-categories');
            exit;
        }
    }

    public function editCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['category_name'];
            $imagePath = $_POST['existing_image'] ?? '';

            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
                $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
                $newFileName = uniqid() . '.' . $ext;
                $imagePath = 'public/uploads/categories/' . $newFileName;
                move_uploaded_file($_FILES['image_file']['tmp_name'], $imagePath);
            }

            $this->categoryModel->update($id, [
                'category_name' => $name,
                'image' => $imagePath
            ]);

            header('Location: ?page=admin-categories');
            exit;
        }
    }

    public function deleteCategory() {
        $id = $_GET['id'] ?? 0;

        // Xóa ảnh nếu có
        $category = $this->categoryModel->getById($id);
        if ($category && file_exists($category['image'])) {
            unlink($category['image']);
        }

        $this->categoryModel->delete($id);
        header('Location: ?page=admin-categories');
        exit;
    }
    // ================= QUẢN LÝ TÀI KHOẢN =================
    public function manageAccounts() {
        $accountModel = new AccountModel($this->conn);
        $accounts = $accountModel->getAll();

        include 'views/manageAccounts.php';
    }

    public function deleteAccount() {
        $id = $_GET['id'] ?? 0;
        $accountModel = new AccountModel($this->conn);
        if ($accountModel->delete($id)) {
            header('Location: ?page=admin-accounts');
        } else {
            echo "<p style='color:red;'>Không thể xóa tài khoản này!</p>";
        }
    }

    public function addAccount() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $role = $_POST['role'];

            $accountModel = new AccountModel($this->conn);
            $success = $accountModel->add([
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]);

            if ($success) {
                header('Location: ?page=admin-accounts');
                exit;
            } else {
                echo "<p style='color:red;'>Thêm tài khoản thất bại</p>";
            }
        }

        include 'views/add-account.php';
    }

    // ================= THỐNG KÊ SẢN PHẨM ĐÃ BÁN =================
    public function salesReport() {
        $report = $this->model->getSalesReport(); // $this->model là ProductModel
        include 'views/sales_report.php';
    }

}

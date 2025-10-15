<?php
class ProductModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getTopProducts($limit = 3) {
        $sql = "SELECT * FROM products ORDER BY RAND() LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getDiscountedProducts($limit = 5) {
        $sql = "SELECT * FROM products WHERE is_discounted > 0 ORDER BY RAND() LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllProducts() {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }


    public function getTrustedProducts($category_id = 0, $limit = 6) {
        if ($category_id > 0) {
            $sql = "SELECT * FROM products WHERE is_trusted = 1 AND category_id = ? ORDER BY RAND() LIMIT ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $category_id, $limit);
        } else {
            $sql = "SELECT * FROM products WHERE is_trusted = 1 ORDER BY RAND() LIMIT ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $limit);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getByCategoryName($name, $limit = 5) {
        $catStmt = $this->conn->prepare("SELECT id FROM categories WHERE category_name = ? LIMIT 1");
        $catStmt->bind_param("s", $name);
        $catStmt->execute();
        $catResult = $catStmt->get_result()->fetch_assoc();
        $catId = $catResult['id'] ?? 0;
        if ($catId <= 0) return [];

        $stmt = $this->conn->prepare("SELECT * FROM products WHERE category_id = ? ORDER BY id DESC LIMIT ?");
        $stmt->bind_param("ii", $catId, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

        // Kiểm tra đơn hàng thuộc về người dùng
    public function getOrderByIdAndUser($order_id, $user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Hủy đơn hàng (cập nhật trạng thái)
    public function cancelOrder($order_id, $user_id) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = 'Đã hủy' WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $order_id, $user_id);
        return $stmt->execute();
    }
}

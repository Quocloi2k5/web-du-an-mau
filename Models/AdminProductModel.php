<?php
class ProductModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả sản phẩm (có thể sắp xếp)
    public function getAll($order = 'id', $dir = 'asc') {
        $allowedColumns = ['id', 'name', 'price', 'category_id'];
        $order = in_array($order, $allowedColumns) ? $order : 'id';
        $dir = strtolower($dir) === 'desc' ? 'DESC' : 'ASC';

        $sql = "SELECT * FROM products ORDER BY $order $dir";
        $result = $this->conn->query($sql);

        $products = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[$row['id']] = $row;
            }
        }

        return $products;
    }

    // Lấy một sản phẩm theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Thêm sản phẩm mới
    public function add($data) {
        $stmt = $this->conn->prepare("
            INSERT INTO products (name, price, category_id, image, brand, status, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "sdissss",
            $data['name'],
            $data['price'],
            $data['category_id'],
            $data['image'],
            $data['brand'],
            $data['status'],
            $data['description']
        );
        return $stmt->execute();
    }

    // Cập nhật sản phẩm
    public function update($id, $data) {
        $stmt = $this->conn->prepare("
            UPDATE products SET
                name = ?, 
                price = ?, 
                category_id = ?, 
                image = ?, 
                brand = ?, 
                status = ?, 
                description = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "sdissssi",
            $data['name'],
            $data['price'],
            $data['category_id'],
            $data['image'],
            $data['brand'],
            $data['status'],
            $data['description'],
            $id
        );
        return $stmt->execute();
    }

    // Xóa sản phẩm
    public function delete($id) {
        // Lấy ảnh để xóa file sau khi xóa DB
        $product = $this->getById($id);
        if ($product && !empty($product['image']) && file_exists($product['image'])) {
            unlink($product['image']);
        }

        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Hàm getSalesReport() được sửa lại
    public function getSalesReport() {
        $sql = "
            SELECT 
                p.id AS product_id,
                p.name AS product_name,
                oi.quantity AS quantity_sold,
                oi.price AS unit_price,
                (oi.quantity * oi.price) AS total_revenue,
                o.created_at AS sale_date,
                o.customer_name
            FROM 
                order_items oi
            INNER JOIN 
                products p ON oi.product_id = p.id
            INNER JOIN 
                orders o ON oi.order_id = o.id
            WHERE 
                o.status = 'Đã xác nhận'
            ORDER BY 
                o.created_at DESC
        ";

        $result = $this->conn->query($sql);
        $report = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $report[] = $row;
            }
        }
        return $report;
    }
}

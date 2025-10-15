<?php
// File: Models/HomeModel.php
class HomeModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getCategories() {
        $categories = [];
        $catResult = $this->conn->query("SELECT id, category_name, image FROM categories");
        if ($catResult) {
            while ($row = $catResult->fetch_assoc()) {
                $categories[$row['id']] = [
                    'name' => $row['category_name'],
                    'image' => $row['image']
                ];
            }
        }
        return $categories;
    }

    public function getProducts() {
        $products = [];
        $result = $this->conn->query("SELECT * FROM products");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        return $products;
    }
}

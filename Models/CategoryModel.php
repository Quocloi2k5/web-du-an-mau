<?php
class CategoryModel {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
    $result = mysqli_query($this->conn, "SELECT * FROM categories ORDER BY id DESC");
    $categories = []; // Khởi tạo mảng categories
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[$row['id']] = $row; // Lưu thông tin mỗi category vào mảng với key là id
    }
    return $categories; // Trả về mảng categories
}
    public function getById($id) {
        $result = mysqli_query($this->conn, "SELECT * FROM categories WHERE id = $id");
        return mysqli_fetch_assoc($result);
    }

    public function add($data) {
        $name = mysqli_real_escape_string($this->conn, $data['category_name']);
        $image = mysqli_real_escape_string($this->conn, $data['image']);
        $sql = "INSERT INTO categories (category_name, image) VALUES ('$name', '$image')";
        return mysqli_query($this->conn, $sql);
    }

    public function update($id, $data) {
        $name = mysqli_real_escape_string($this->conn, $data['category_name']);
        $image = mysqli_real_escape_string($this->conn, $data['image']);
        $sql = "UPDATE categories SET category_name = '$name', image = '$image' WHERE id = $id";
        return mysqli_query($this->conn, $sql);
    }

    public function delete($id) {
        return mysqli_query($this->conn, "DELETE FROM categories WHERE id = $id");
    }
}

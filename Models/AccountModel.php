<?php
class AccountModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Lấy tất cả tài khoản
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM users ORDER BY id ASC");
        $accounts = [];
        while ($row = $result->fetch_assoc()) {
            $accounts[] = $row;
        }
        return $accounts;
    }

    // Thêm tài khoản
    public function add($data) {
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt->bind_param("ssss", $data['username'], $data['email'], $passwordHash, $data['role']);
        return $stmt->execute();
    }

    // Xóa tài khoản
    public function delete($id) {
        if ($id == 1) return false; // không xóa admin mặc định
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

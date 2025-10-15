<?php
require_once 'db.php'; // Kết nối CSDL

class UserModel {
    public static function findByUsername($username) {
        $conn = getConnection(); // Sử dụng hàm getConnection() từ db.php
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    public static function findByEmail($email) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }

    public static function createUser($username, $email, $password) {
        $conn = getConnection();
        $role = 'user'; // mặc định
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        
        if ($stmt === false) {
            // Nếu không thể chuẩn bị câu lệnh, in ra lỗi SQL
            die('Lỗi chuẩn bị câu lệnh: ' . $conn->error);
        }
        
        $stmt->bind_param("ssss", $username, $email, $password, $role);
        
        if ($stmt->execute()) {
            return true;
        } else {
            // Nếu câu lệnh không thành công, in ra lỗi thực thi
            die('Lỗi thực thi câu lệnh: ' . $stmt->error);
        }
    }


    public static function findForLogin($username) {
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT id, username AS usernameFetched, email, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc(); // trả về mảng liên kết
    }

    public static function deleteByUsername($username) {
        $conn = getConnection();
        $stmt = $conn->prepare("DELETE FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        return $stmt->execute();
    }
}

<?php
require_once 'Models/UserModel.php';

class AccountController {
    public function register() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $email = trim($_POST['email']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email không hợp lệ.";
                include 'views/register.php';
                return;
            }

            $stmt = UserModel::findByUsername($username);
            if ($stmt->num_rows > 0) {
                $error = "Tên đăng ký đã tồn tại, vui lòng chọn tên khác.";
                $stmt->close();
                include 'views/register.php';
                return;
            }
            $stmt->close();

            $stmt = UserModel::findByEmail($email);
            if ($stmt->num_rows > 0) {
                $error = "Email này đã được đăng ký, vui lòng dùng email khác.";
                $stmt->close();
                include 'views/register.php';
                return;
            }
            $stmt->close();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if (UserModel::createUser($username, $email, $passwordHash)) {
                header("Location: index.php?page=login");
                exit;
            } else {
                $error = "Lỗi khi đăng ký, thử lại sau.";
                include 'views/register.php';
                return;
            }
        }

        include 'views/register.php';
    }


    public static function login($username, $password) {
        $user = UserModel::findForLogin($username);
        if ($user && password_verify($password, $user['password'])) {
            if (session_status() === PHP_SESSION_NONE) session_start();

            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['usernameFetched'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['usernameFetched'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            return "Đăng nhập thành công!";
        }

        return "Sai tên đăng nhập hoặc mật khẩu!";
    }

    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $message = self::login($username, $password);

            if ($message === "Đăng nhập thành công!") {
                if ($_SESSION['role'] === 'admin') {
                    header("Location: views/admin/admin.php");
                } else {
                    header("Location: index.php?page=home");
                }
                exit;
            } else {
                echo "<p style='color:red;'>$message</p>";
            }
        }

        include 'views/login.php';
    }


    public function deleteAccount() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['username'])) {
            header("Location: index.php?page=login");
            exit;
        }

        if (UserModel::deleteByUsername($_SESSION['username'])) {
            session_destroy();
            header("Location: index.php?page=register");
            exit;
        } else {
            echo "Có lỗi xảy ra khi xóa tài khoản. Vui lòng thử lại.";
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
?>
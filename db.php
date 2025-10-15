<?php
$host = 'localhost';
$dbname = 'dangnhapvsdangki';
$user = 'root';
$password = '091125';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

function getConnection() {
    global $conn;
    return $conn;
}
?>

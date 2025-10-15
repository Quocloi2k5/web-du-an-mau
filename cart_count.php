<?php
session_start();
require_once 'db.php';
$count = 0;
if (isset($_SESSION['user'])) {
    $user_id = $_SESSION['user']['id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($count_result);
    $stmt->fetch();
    $stmt->close();
    $count = $count_result ?? 0;
}
echo $count;
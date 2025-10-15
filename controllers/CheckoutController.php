<?php
// File: Controllers/CheckoutController.php
require_once 'Models/CheckoutModel.php';

class CheckoutController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new CheckoutModel($conn);
    }

    public function checkout()
    {
        if (!isset($_SESSION['username'])) {
            header('Location: ?page=login');
            exit;
        }
        include 'views/checkout.php';
    }

    public function handleCheckout($postData)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $result = $this->model->processCheckout($postData, $_SESSION['user']);

        if ($result['success']) {
            $_SESSION['last_order'] = $result['order_info'];
            header("Location: index.php?page=checkout-success");
            exit();
        } else {
            echo "<p style='color:red;'>" . htmlspecialchars($result['message']) . "</p>";
        }
    }

    public function checkoutSuccess()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['last_order'])) {
            header("Location: index.php?page=home");
            exit;
        }

        $order = $_SESSION['last_order'];
        unset($_SESSION['last_order']);
        include 'views/checkout-success.php';
    }
}
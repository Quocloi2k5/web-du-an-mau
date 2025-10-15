<?php
// File: Models/CheckoutModel.php
class CheckoutModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function processCheckout($postData, $user)
    {
        $fullname = trim($postData['name'] ?? '');
        $address = trim($postData['address'] ?? '');
        $phone = trim($postData['phone'] ?? '');
        $user_id = $user['id'] ?? 0;

        if (!$fullname || !$address || !$phone) {
            return ['success' => false, 'message' => 'Vui lòng nhập đầy đủ thông tin hợp lệ!'];
        }

        $sql = "SELECT cart.id, cart.product_id, cart.quantity, products.price
                FROM cart
                JOIN products ON cart.product_id = products.id
                WHERE cart.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return ['success' => false, 'message' => 'Lỗi lấy giỏ hàng: ' . $this->conn->error];

        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return ['success' => false, 'message' => 'Giỏ hàng trống. Không thể đặt hàng.'];
        }

        $total = 0;
        $cartItems = [];
        while ($row = $result->fetch_assoc()) {
            $total += $row['price'] * $row['quantity'];
            $cartItems[] = $row;
        }
        $stmt->close();

        $this->conn->begin_transaction();
        try {
            $insertOrder = $this->conn->prepare("INSERT INTO orders (user_id, customer_name, customer_address, customer_phone, total_amount, status, created_at) VALUES (?, ?, ?, ?, ?, 'Chờ xác nhận', NOW())");
            if (!$insertOrder) throw new Exception("Lỗi thêm đơn hàng: " . $this->conn->error);

            $insertOrder->bind_param("isssd", $user_id, $fullname, $address, $phone, $total);
            $insertOrder->execute();
            $orderId = $insertOrder->insert_id;
            $insertOrder->close();

            $insertItem = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            if (!$insertItem) throw new Exception("Lỗi thêm chi tiết đơn hàng: " . $this->conn->error);

            foreach ($cartItems as $item) {
                $insertItem->bind_param("iiid", $orderId, $item['product_id'], $item['quantity'], $item['price']);
                $insertItem->execute();
            }
            $insertItem->close();

            $deleteCart = $this->conn->prepare("DELETE FROM cart WHERE user_id = ?");
            if (!$deleteCart) throw new Exception("Lỗi xóa giỏ hàng: " . $this->conn->error);

            $deleteCart->bind_param("i", $user_id);
            $deleteCart->execute();
            $deleteCart->close();

            $this->conn->commit();

            return [
                'success' => true,
                'order_info' => [
                    'order_id' => $orderId,
                    'fullname' => $fullname,
                    'address' => $address,
                    'phone' => $phone,
                    'total' => $total
                ]
            ];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}

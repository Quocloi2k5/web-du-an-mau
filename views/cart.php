<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';
global $conn;

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    echo "<p style='color:red;'>⚠️ " . ($lang['not_logged_in'] ?? 'Bạn chưa đăng nhập.') . " <a href='index.php?page=login'>" . ($lang['login'] ?? 'Đăng nhập') . "</a></p>";
    exit;
}

$user_id = $_SESSION['user']['id'];

// Xử lý cập nhật số lượng
if (isset($_POST['update_quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $new_qty = intval($_POST['new_quantity']);
    if ($new_qty > 0) {
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $update->bind_param("iii", $new_qty, $cart_id, $user_id);
        $update->execute();
        $update->close();
        echo "<p style='color:green;'>✅ " . ($lang['update_success'] ?? 'Cập nhật số lượng thành công!') . "</p>";
    } else {
        echo "<p style='color:red;'>" . ($lang['qty_gt_zero'] ?? 'Số lượng phải lớn hơn 0.') . "</p>";
    }
}

// Xử lý xóa sản phẩm khỏi giỏ
if (isset($_POST['delete_item'])) {
    $cart_id = intval($_POST['cart_id']);
    $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $del->bind_param("ii", $cart_id, $user_id);
    $del->execute();
    $del->close();
    echo "<p style='color:green;'>✅ " . ($lang['delete_success'] ?? 'Đã xóa sản phẩm khỏi giỏ hàng!') . "</p>";
}

// Xử lý thêm sản phẩm mới vào giỏ (như cũ)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Kiểm tra sản phẩm đã tồn tại trong giỏ chưa
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->bind_result($cart_id, $old_qty);
        $check->fetch();
        $new_qty = $old_qty + $quantity;

        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $cart_id);
        $update->execute();
        $update->close();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $product_id, $quantity);
        $insert->execute();
        $insert->close();
    }

    $check->close();
    echo "<p style='color:green;'>✅ " . ($lang['add_success'] ?? 'Đã thêm sản phẩm vào giỏ hàng!') . "</p>";
}

// Lấy giỏ hàng kèm hình ảnh
$sql = "SELECT cart.id as cart_id, products.name, products.price, products.image, cart.quantity
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo '<nav class="cart-nav">
        <a href="index.php?page=orders_list" class="cartbtn cart-checkout-btn">' . htmlspecialchars($lang['order_list'] ?? 'Thông tin đơn hàng') . '</a>
    </nav>';

echo "<h2 class='cart-title'>🛒 " . ($lang['your_cart'] ?? 'Giỏ hàng của') . " {$_SESSION['user']['username']}</h2>";

$total = 0;
if ($result->num_rows > 0) {
    echo "<table class='cart-table'>";
    echo "<tr>
            <th>" . ($lang['image'] ?? 'Hình ảnh') . "</th>
            <th>" . ($lang['product'] ?? 'Sản phẩm') . "</th>
            <th>" . ($lang['price'] ?? 'Giá') . "</th>
            <th>" . ($lang['quantity'] ?? 'Số lượng') . "</th>
            <th>" . ($lang['subtotal'] ?? 'Tạm tính') . "</th>
            <th>" . ($lang['action'] ?? 'Hành động') . "</th>
        </tr>";
    while ($row = $result->fetch_assoc()) {
        $subtotal = $row['price'] * $row['quantity'];
        $total += $subtotal;

        echo "<tr>";
        echo "<td><img src='views/admin/{$row['image']}' alt='{$row['name']}' class='cart-img'></td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>" . number_format($row['price'], 0, ',', '.') . "₫</td>";
        echo "<td>
                <form method='POST' class='cart-qty-form'>
                    <input type='hidden' name='cart_id' value='{$row['cart_id']}'>
                    <input type='number' name='new_quantity' value='{$row['quantity']}' min='1' class='cart-qty-input'>
                    <button type='submit' name='update_quantity' class='cart-btn cart-update-btn'>" . ($lang['update'] ?? 'Cập nhật') . "</button>
                </form>
            </td>";
        echo "<td>" . number_format($subtotal, 0, ',', '.') . "₫</td>";
        echo "<td>
                <form method='POST' class='cart-delete-form'>
                    <input type='hidden' name='cart_id' value='{$row['cart_id']}'>
                    <button type='submit' name='delete_item' class='cart-btn cart-delete-btn' onclick='return confirm(\"" . ($lang['confirm_delete_product'] ?? 'Bạn có chắc muốn xóa sản phẩm này?') . "\")'>" . ($lang['delete'] ?? 'Xóa') . "</button>
                </form>
            </td>";
        echo "</tr>";
    }
    echo "<tr class='cart-total-row'><td colspan='4'><strong>" . ($lang['total'] ?? 'Tổng cộng') . "</strong></td><td colspan='2'><strong>" . number_format($total, 0, ',', '.') . "₫</strong></td></tr>";
    echo "</table>";
    // Chỉ hiển thị nút thanh toán khi có sản phẩm
    echo '<a href="index.php?page=checkout" class="cart-btn cart-checkout-btn">' . ($lang['checkout'] ?? 'Thanh toán') . '</a>';
} else {
    echo "<p class='cart-empty'>" . ($lang['cart_empty'] ?? 'Giỏ hàng trống.') . "</p>";
}
?>
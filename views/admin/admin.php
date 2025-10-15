<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Admin Elephant Store</title>
    <link rel="stylesheet" href="css/add-product.css">
    <link rel="stylesheet" href="css/addcategories.css">
    <link rel="stylesheet" href="css/edit-product.css">
    <link rel="stylesheet" href="css/manageAccounts.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/add-account.css">
    <link rel="stylesheet" href="css/admin-order.css">


</head>
<body>
    <header>
            <div class="container-fluid">
                <a class="navbar-brand" href="admin.php">Admin Dashboard</a>
            </div>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="navbar-actions">
                    <a class="btn" href="../../index.php?page=login">← Quay về đăng nhập</a>
            </div>
        </nav>
    </header>
    <div class="phan-2main">
        <div class="sidebar">
            <h5 class="px-3 py-2">👑 Trang quản trị Admin</h5>
            <ul class="nav flex-column dashboard-nav">
                <li class="nav-item"><a class="nav-link" href="?page=admin-manage-products">📦 Quản lý sản phẩm</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin-orders">🧺 Quản lý đơn hàng</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin-categories">🏷️ Quản lý danh mục</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin-accounts">👤 Quản lý tài khoản</a></li>
                <li class="nav-item"><a class="nav-link" href="?page=admin-sales-report">💹Xem thống kê bán hàng</a></li>
            </ul>
        </div>
    <div class="phan2-2">
            <?php
                require_once '../../db.php';
                require_once '../../controllers/AdminController.php';
                require_once '../../helpers.php';

                session_start();

                $AdminController = new AdminController($conn);
                $adminProductController = new AdminController($conn);

                // Kiểm tra xem admin đã đăng nhập chưa
                function checkLogin() {
                    return isset($_SESSION['admin']);
                }

                $page = $_GET['page'] ?? 'home';
                $action = $_GET['action'] ?? null;
                $id = isset($_GET['id']) ? (int)$_GET['id'] : null;

                switch ($page) {
                    case 'admin-manage-products':
                        $adminProductController->manage();
                        break;
                    case 'admin-add-product':
                        $adminProductController->add();
                        break;
                    case 'admin-edit-product':
                        $adminProductController->edit();
                        break;
                    case 'admin-delete-product':
                        $adminProductController->delete();
                        break;

                    case 'admin-categories':
                        $AdminController->manageCategories();
                        break;
                    case 'admin-add-category':
                        $AdminController->addCategory();
                        break;
                    case 'admin-edit-category':
                        $AdminController->editCategory();
                        break;
                    case 'admin-delete-category':
                        $AdminController->deleteCategory();
                        break;

                    case 'admin-accounts':
                        $AdminController->manageAccounts();
                        break;
                    case 'admin-delete-account':
                        $AdminController->deleteAccount();
                        break;
                    case 'admin-add-account':
                        $AdminController->addAccount();
                        break;

                    case 'admin-sales-report':
                        $AdminController->salesReport();
                        break;

                    case 'admin-orders':
                        // Nếu có hành động phụ (confirm, cancel, delete)
                        if ($action && $id) {
                            switch ($action) {
                                case 'confirm':
                                    $AdminController->confirmOrder($id);
                                    break;
                                case 'cancel':
                                    $AdminController->cancelOrder($id);
                                    break;
                                case 'delete':
                                    $AdminController->deleteOrder($id);
                                    break;
                                default:
                                    $AdminController->manageOrders(); // nếu không khớp hành động
                            }
                        } else {
                            $AdminController->manageOrders();
                        }
                        break;

                    default:
                        echo "<div style='padding:20px; color:green; text-align:center;'><h2>Chào bạn đến với trang admin của cửa hàng Elephant Store <br>Hãy lựa chọn các danh mục!</h2></div>";
                        break;
                }
            ?>
    </div>
</body>
</html>

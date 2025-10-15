<?php
require_once __DIR__ . '/../db.php';
// Lấy danh mục
$stmt = $conn->query("SELECT id, category_name FROM categories");
$categories = $stmt->fetch_all(MYSQLI_ASSOC);
?>
<nav class="nav">
    <div class="container">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="?page=home">
                    <?= $lang['home'] ?? 'Trang chủ' ?>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" 
                    href="#" 
                    id="navbarDropdownMenuLink" 
                    role="button" 
                    data-bs-toggle="dropdown" 
                    aria-expanded="false">
                    <?= $lang['category'] ?? 'Danh mục' ?>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                    <?php foreach ($categories as $cat): ?>
                        <?php if ($cat['category_name'] != 'Áo'): ?>
                            <li>
                                <a class="dropdown-item" href="?page=allproduct&category_id=<?= $cat['id'] ?>">
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <!-- <li class="dropdown-submenu">
                        <a class="dropdown-item dropdown-toggle" href="#">
                            menu
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Áo thun</a></li>
                            <li><a class="dropdown-item" href="#">Áo sơ mi</a></li>
                            <li><a class="dropdown-item" href="#">Áo polo</a></li>
                        </ul>
                    </li> -->
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="?page=allproduct">
                    <?= $lang['all_products'] ?? 'Tất cả sản phẩm' ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?page=shop-info">
                    <?= $lang['shop_info'] ?? 'Thông tin shop' ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?page=account-info">
                    <?= $lang['account_info'] ?? 'Thông tin tài khoản' ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?page=cart">
                    <?= $lang['cart'] ?? 'Giỏ hàng' ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?page=contact">
                    <?= $lang['contact'] ?? 'Liên hệ' ?>
                </a>
            </li>
        </ul>
    </div>
</nav>

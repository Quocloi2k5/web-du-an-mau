<?php
$search = $_GET['search'] ?? '';
$category_id = $_GET['category_filter'] ?? ($_GET['category_id'] ?? 0);

// Hàm chuyển tiếng Việt có dấu sang không dấu
function vn_to_latin($str) {
    $unicode = [
        'a' => 'á|à|ả|ã|ạ|ă|ắ|ằ|ẳ|ẵ|ặ|â|ấ|ầ|ẩ|ẫ|ậ',
        'd' => 'đ',
        'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
        'i' => 'í|ì|ỉ|ĩ|ị',
        'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
        'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
        'y' => 'ý|ỳ|ỷ|ỹ|ỵ'
    ];
    foreach ($unicode as $nonAccent => $accent) {
        $str = preg_replace("/($accent)/iu", $nonAccent, $str);
    }
    return $str;
}

// Thiết lập phân trang
$products_per_page = 10; // Số sản phẩm trên mỗi trang
$current_page = isset($_GET['paged']) ? (int)$_GET['paged'] : 1;
if ($current_page < 1) {
    $current_page = 1;
}
$offset = ($current_page - 1) * $products_per_page;

// 1. Truy vấn để đếm tổng số sản phẩm
$count_sql = "SELECT COUNT(*) AS total FROM products WHERE 1";
$count_params = [];
$count_types = '';

if (!empty($search)) {
    $search_term = '%' . mb_strtolower($search) . '%';
    $count_sql .= " AND LOWER(name) LIKE ?";
    $count_params[] = $search_term;
    $count_types .= 's';
}

if ($category_id > 0) {
    $count_sql .= " AND category_id = ?";
    $count_params[] = $category_id;
    $count_types .= 'i';
}

$count_stmt = $conn->prepare($count_sql);
if ($count_stmt === false) {
    die("Lỗi chuẩn bị câu lệnh đếm: " . $conn->error);
}
if (!empty($count_params)) {
    $count_stmt->bind_param($count_types, ...$count_params);
}
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_products = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $products_per_page);

// 2. Truy vấn để lấy sản phẩm của trang hiện tại
$sql = "SELECT * FROM products WHERE 1";
$params = [];
$types = '';

if (!empty($search)) {
    $search_term = '%' . mb_strtolower($search) . '%';
    $sql .= " AND LOWER(name) LIKE ?";
    $params[] = $search_term;
    $types .= 's';
}

if ($category_id > 0) {
    $sql .= " AND category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}

$sql .= " ORDER BY id DESC LIMIT ? OFFSET ?";
$params[] = $products_per_page;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Lỗi chuẩn bị câu lệnh: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Lấy các tham số URL hiện tại để giữ lại khi phân trang
$query_string = http_build_query([
    'page' => 'allproduct',
    'search' => $search,
    'category_filter' => $category_id
]);
?>

<div class="allproduct-container mt-4 d-flex align-items-center justify-content-end gap-3">
    <form method="GET" action="#searchResult" class="allproduct-search-form m-0 d-flex align-items-center gap-3">
        <input type="hidden" name="page" value="allproduct">
        <input type="hidden" name="category_filter" value="<?= htmlspecialchars($category_id) ?>">

        <input type="text" name="search" class="allproduct-search-input"
            placeholder="<?= $lang['search_placeholder'] ?? 'Tìm kiếm sản phẩm...' ?>"
            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">

        <button type="submit" class="allproduct-search-btn">
            <?= $lang['search'] ?? 'Tìm kiếm' ?>
        </button>
    </form>
</div>

<h2 class="allproduct-section-title mt-4" id="searchResult"><?= $lang['all_product_list'] ?? 'Danh sách tất cả sản phẩm' ?></h2>
<div class="allproduct-list">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 justify-content-center p-3">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($product = $result->fetch_assoc()):
        ?>
                <div class="col">
                    <div class="allproduct-card">
                        <img src="views/admin/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="allproduct-image" loading="lazy">
                        <div class="allproduct-card-body">
                            <h6 class="allproduct-title">
                                <?php
                                $desc = strip_tags($product['name']);
                                echo htmlspecialchars(mb_strlen($desc) > 30 ? mb_substr($desc, 0, 30) . '...' : $desc);
                                ?>
                            </h6>
                            <p class="allproduct-price"><?= number_format($product['price'], 0, '', ',') ?> VNĐ</p>
                            <a href="?page=product&id=<?= $product['id'] ?>" class="allproduct-btn-detail">
                                <?= $lang['view_detail'] ?? 'Xem chi tiết' ?>
                            </a>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        } else {
            echo "<p class='text-center'>" . ($lang['no_product_found'] ?? 'Không tìm thấy sản phẩm nào.') . "</p>";
        }
        ?>
    </div>
</div>

<?php if ($total_pages > 1): ?>
    <nav aria-label="Phân trang sản phẩm">
        <ul class="pagination justify-content-center mt-4">
            <li class="page-item <?= ($current_page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?<?= $query_string ?>&paged=<?= $current_page - 1 ?>" tabindex="-1" aria-disabled="<?= ($current_page <= 1) ? 'true' : 'false' ?>">Trước</a>
            </li>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($i === $current_page) ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= $query_string ?>&paged=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <li class="page-item <?= ($current_page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?<?= $query_string ?>&paged=<?= $current_page + 1 ?>">Sau</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>
<h2>Thống kê sản phẩm đã bán</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID sản phẩm</th>
            <th>Tên sản phẩm</th>
            <th>Ngày bán</th>
            <th>Tên người mua</th>
            <th>Số lượng bán</th>
            <th>Tổng doanh thu</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $totalQty = 0;
    $totalRevenue = 0;

    // Kiểm tra xem $report có dữ liệu không
    if (!empty($report)):
        foreach ($report as $row): 
            $totalQty += $row['quantity_sold'];
            $totalRevenue += $row['total_revenue'];
    ?>
        <tr>
            <td><?= htmlspecialchars($row['product_id']) ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= htmlspecialchars($row['sale_date']) ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['quantity_sold']) ?></td>
            <td><?= number_format($row['total_revenue'], 0, ',', '.') ?> đ</td>
        </tr>
    <?php 
        endforeach; 
    endif;
    ?>
    
    <!-- Tổng cộng -->
    <tr style="font-weight: bold; background-color: #f0f0f0;">
        <td colspan="4">TỔNG CỘNG</td>
        <td><?= $totalQty ?></td>
        <td><?= number_format($totalRevenue, 0, ',', '.') ?> đ</td>
    </tr>
    </tbody>
</table>

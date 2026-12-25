<?php
require_once 'config.php';
protectAdmin();
$year=filter_var($_GET['year']??date('Y'),FILTER_VALIDATE_INT,['options'=>['min_range'=>2000,'max_range'=>2100]])?:((int)date('Y'));
$period=is_string($_GET['period']??null)?$_GET['period']:'month';
if (!in_array($period,['month','quarter','year'],true)) $period='month';
$expr=['month'=>'MONTH(created_at)','quarter'=>'QUARTER(created_at)','year'=>'YEAR(created_at)'][$period];
$stats = rows(
    "SELECT $expr bucket,
        COUNT(DISTINCT order_group_id) orders_count,
        SUM(quantity) units,
        SUM(total_amount*quantity) revenue
      FROM orders
      WHERE status='Completed' AND YEAR(created_at)=?
      GROUP BY $expr ORDER BY bucket",
    'i',
    $year
);
$total=array_sum(array_column($stats,'revenue'));
$max=max(array_merge([1],array_column($stats,'revenue')));
$top = rows(
    "SELECT COALESCE(o.product_name,p.name,CONCAT('SP #',o.product_id)) name,
        SUM(o.quantity) units,
        SUM(o.total_amount*o.quantity) revenue
     FROM orders o
     LEFT JOIN products p ON p.id=o.product_id
     WHERE o.status='Completed' AND YEAR(o.created_at)=?
     GROUP BY o.product_id,COALESCE(o.product_name,p.name,CONCAT('SP #',o.product_id))
     ORDER BY units DESC LIMIT 10",
    'i',
    $year
);
$adminTitle='Thống kê đơn hàng';
include 'admin-header.php';
?>
<div class="page-heading">
    <div>
        <h1>Thống kê đơn hàng</h1>
        <p>Doanh thu tính từ các dòng đơn có trạng thái Thành công.</p>
    </div>
</div>
<form class="card p-3 mb-3" method="get">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label for="year">Năm</label>
            <input id="year" class="form-control" name="year" type="number" min="2000" max="2100" value="<?= $year ?>">
        </div>
        <div class="col-md-4">
            <label for="period">Nhóm thời gian</label>
            <select id="period" name="period" class="form-select">
                <?php foreach (['month'=>'Tháng','quarter'=>'Quý','year'=>'Năm'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $period===$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Áp dụng</button>
        </div>
    </div>
</form>
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="metric-card metric-blue">
            <div class="metric-content">
                <small>Doanh thu</small>
                <strong><?= money($total) ?></strong>
            </div>
            <span class="metric-icon">
                <i class="fas fa-coins"></i>
            </span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card metric-green">
            <div class="metric-content">
                <small>Đơn thành công</small>
                <strong><?= array_sum(array_column($stats,'orders_count')) ?></strong>
            </div>
            <span class="metric-icon">
                <i class="fas fa-clipboard-list"></i>
            </span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card metric-cyan">
            <div class="metric-content">
                <small>Sản phẩm đã bán</small>
                <strong><?= array_sum(array_column($stats,'units')) ?></strong>
            </div>
            <span class="metric-icon">
                <i class="fas fa-boxes"></i>
            </span>
        </div>
    </div>
</div>
<div class="card p-3 mb-3">
    <h2>Doanh thu theo kỳ</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kỳ</th>
                    <th>Số đơn</th>
                    <th>Số lượng</th>
                    <th>Doanh thu</th>
                    <th style="min-width:150px">Biểu đồ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats as $r): ?>
                <tr>
                    <td><?= h(['month'=>'Tháng','quarter'=>'Quý','year'=>'Năm'][$period]) ?> <?= (int)$r['bucket'] ?></td>
                    <td><?= (int)$r['orders_count'] ?></td>
                    <td><?= (int)$r['units'] ?></td>
                    <td><?= money($r['revenue']) ?></td>
                    <td>
                        <div class="admin-chart-bar" style="width:<?= (float)$r['revenue']/$max*100 ?>%">
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$stats): ?>
                <tr>
                    <td colspan="5">Không có đơn thành công trong kỳ.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="card p-3">
    <h2>Sản phẩm bán chạy</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top as $r): ?>
                <tr>
                    <td><?= h($r['name']) ?></td>
                    <td><?= (int)$r['units'] ?></td>
                    <td><?= money($r['revenue']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$top): ?>
                <tr>
                    <td colspan="3">Chưa có dữ liệu.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'admin-footer.php'; ?>

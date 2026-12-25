<?php
require_once 'order_helpers.php';
protectAdmin();

// Doanh thu chỉ tính từ trạng thái Completed (Thành công).
$metrics = [
    [
        'label' => 'Tổng doanh thu',
        'value' => money(one("SELECT COALESCE(SUM(total_amount*quantity),0) n FROM orders WHERE status='Completed'")['n']),
        'icon' => 'fa-coins',
        'color' => 'blue'
    ],
    [
        'label' => 'Đơn hàng thành công',
        'value' => one("SELECT COUNT(DISTINCT order_group_id) n FROM orders WHERE status='Completed'")['n'],
        'icon' => 'fa-clipboard-list',
        'color' => 'green'
    ],
    [
        'label' => 'Sản phẩm đang bán',
        'value' => one("SELECT COUNT(*) n FROM products WHERE is_active=1")['n'],
        'icon' => 'fa-boxes',
        'color' => 'cyan'
    ],
    [
        'label' => 'Tài khoản hoạt động',
        'value' => one("SELECT COUNT(*) n FROM users WHERE is_active=1")['n'],
        'icon' => 'fa-users',
        'color' => 'gold'
    ]
];

$lastCompleted = one("SELECT MAX(DATE(created_at)) last_day FROM orders WHERE status='Completed'")['last_day'];
$end = $lastCompleted ?: date('Y-m-d');
$requestedEnd = is_string($_GET['end'] ?? null) ? $_GET['end'] : '';
if (preg_match('/^\d{4}-\d{2}-\d{2}$/D', $requestedEnd)) {
    [$y, $m, $d] = array_map('intval', explode('-', $requestedEnd));
    if (checkdate($m, $d, $y)) {
        $end = $requestedEnd;
    }
}
$endDate = new DateTimeImmutable($end);
$startDate = $endDate->modify('-29 days');
$start = $startDate->format('Y-m-d');
$daily = rows(
    "SELECT DATE(created_at) day, SUM(total_amount*quantity) amount
    FROM orders
    WHERE status='Completed' AND created_at >= ? AND created_at < ?
    GROUP BY DATE(created_at) ORDER BY day",
    'ss',
    $start,
    $endDate->modify('+1 day')->format('Y-m-d')
);

// Giữ đủ ngày không phát sinh đơn để biểu đồ không gây hiểu nhầm.
$amounts = [];
foreach ($daily as $r) {
    $amounts[$r['day']] = (float)$r['amount'];
}
$chartRows = [];
for ($i = 0; $i < 30; $i++) {
    $day = $startDate->modify('+' . $i . ' days');
    $chartRows[] = [
        'label' => $day->format('d/m'),
        'date' => $day->format('d/m/Y'),
        'value' => $amounts[$day->format('Y-m-d')] ?? 0
    ];
}

$recent = rows(
    "SELECT order_group_id,MAX(created_at) created_at,MAX(status) status,
    SUM(total_amount*quantity) total
    FROM orders GROUP BY order_group_id ORDER BY MAX(id) DESC LIMIT 8"
);
$low = rows(
    "SELECT id,name,quantity FROM products
    WHERE is_active=1 AND quantity<=5 ORDER BY quantity,id LIMIT 8"
);
$adminTitle = 'Bảng điều khiển';
include 'admin-header.php';
?>

<div class="page-heading">
    <div>
        <h1>Bảng điều khiển</h1>
        <p>Tổng quan cửa hàng TiniTech</p>
    </div>
    <a class="btn btn-primary" href="admin-stats.php">
        <i class="fas fa-chart-bar"></i> Xem thống kê
    </a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($metrics as $metric): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="metric-card metric-<?= h($metric['color']) ?>">
                <div class="metric-content">
                    <small><?= h($metric['label']) ?></small>
                    <strong><?= h($metric['value']) ?></strong>
                </div>
                <span class="metric-icon"><i class="fas <?= h($metric['icon']) ?>"></i></span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<section class="card chart-card mb-4">
    <div class="chart-heading">
        <div>
            <h2>Biểu đồ doanh thu</h2>
            <p class="text-muted mb-0">
                <?= h($startDate->format('d/m/Y')) ?> – <?= h($endDate->format('d/m/Y')) ?>
                · Chỉ tính đơn thành công, theo ngày tạo đơn
            </p>
        </div>
        <form method="get" class="chart-period">
            <label for="chart-end">Đến ngày</label>
            <input type="date" name="end" id="chart-end" class="form-control" required value="<?= h($end) ?>">
            <button class="btn btn-outline-primary">Xem</button>
        </form>
    </div>
    <div class="chart-legend"><span></span> Doanh thu theo ngày</div>
    <div class="revenue-chart-shell">
        <canvas id="revenue-chart" tabindex="0" role="img" aria-label="Biểu đồ đường doanh thu theo ngày. Dùng mũi tên trái hoặc phải để xem từng ngày."></canvas>
        <div id="revenue-tooltip" class="revenue-tooltip" hidden></div>
    </div>
    <script type="application/json" id="revenue-data"><?= json_encode($chartRows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <details class="chart-data">
        <summary>Xem bảng dữ liệu doanh thu</summary>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Ngày</th><th class="text-end">Doanh thu</th></tr></thead>
                <tbody>
                    <?php foreach ($chartRows as $r): ?>
                        <tr>
                            <td><?= h($r['date']) ?></td>
                            <td class="text-end"><?= money($r['value']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </details>
</section>

<div class="row g-3">
    <div class="col-xl-7">
        <section class="card p-4 h-100">
            <h2>Đơn hàng gần đây</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Mã đơn</th><th>Trạng thái</th><th class="text-end">Tổng tiền</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $r): ?>
                            <tr>
                                <td>
                                    <a class="order-link" href="admin-orders.php?order=<?= rawurlencode($r['order_group_id']) ?>"><?= h($r['order_group_id']) ?></a>
                                    <small class="d-block text-muted"><?= h($r['created_at']) ?></small>
                                </td>
                                <td><span class="order-status status-<?= h(status_style($r['status'])) ?>"><?= h(status_label($r['status'])) ?></span></td>
                                <td class="text-end fw-bold"><?= money($r['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$recent): ?>
                            <tr><td colspan="3">Chưa có đơn hàng.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <a class="btn btn-secondary align-self-start mt-auto" href="admin-orders.php">Xem đơn hàng</a>
        </section>
    </div>
    <div class="col-xl-5">
        <section class="card p-4 h-100">
            <h2>Sản phẩm sắp hết hàng</h2>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Sản phẩm</th><th>Tồn kho</th></tr></thead>
                    <tbody>
                        <?php foreach ($low as $p): ?>
                            <tr>
                                <td><a href="edit-product.php?id=<?= (int)$p['id'] ?>"><?= h($p['name']) ?></a></td>
                                <td><span class="order-status status-pending"><?= (int)$p['quantity'] ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$low): ?>
                            <tr><td colspan="2">Không có sản phẩm sắp hết hàng.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <a class="btn btn-secondary align-self-start mt-auto" href="admin-products.php">Quản lý kho</a>
        </section>
    </div>
</div>

<script src="assets/js/revenue-chart.js" defer></script>
<?php include 'admin-footer.php'; ?>

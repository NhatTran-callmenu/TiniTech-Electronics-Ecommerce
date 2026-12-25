<?php
require_once 'order_helpers.php';
protectAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    try {
        update_order(value('group_id'), value('status'));
        flash('Đã cập nhật trạng thái đơn hàng.');
    } catch (Throwable $e) {
        flash(error_message($e), 'danger');
    }
    redirect('admin-orders.php');
}

// Lấy bản ghi đại diện cho từng nhóm đơn; dữ liệu giao hàng lấy từ orders.
$groups = rows(
    'SELECT o.*,u.username,u.fullname,u.email,u.phone
    FROM orders o
    JOIN (SELECT MAX(id) id FROM orders GROUP BY order_group_id) g ON g.id=o.id
    LEFT JOIN users u ON u.id=o.user_id
    ORDER BY o.id DESC'
);
$selectedOrder = is_string($_GET['order'] ?? null) ? $_GET['order'] : '';
$statusOptions = [
    'pending' => 'Chờ duyệt',
    'Paid' => 'Đã thanh toán',
    'Completed' => 'Thành công',
    'Cancelled' => 'Thất bại'
];
$adminTitle = 'Quản lý đơn hàng';
include 'admin-header.php';
?>

<div class="page-heading">
    <div>
        <h1>Quản lý đơn hàng</h1>
        <p><?= count($groups) ?> đơn hàng · TiniTech</p>
    </div>
</div>
<?php show_flash(); ?>

<?php foreach ($groups as $g): ?>
    <?php
    $gid = $g['order_group_id'];
    $items = order_items($gid);
    $total = order_total($items);
    $st = $g['status'];
    $method = $g['payment_method'];
    $currentOption = in_array($st, ['Paid', 'Completed', 'Cancelled'], true) ? $st : 'pending';
    $modalId = 'shipping-' . (int)$g['id'];
    $allowed = [$currentOption];
    if (in_array($st, ['pending', 'AwaitingVerification', 'Success'], true)) {
        if ($method !== 'VNPAY') {
            $allowed[] = 'Paid';
        }
        if ($method !== 'VNPAY' || strtotime($g['created_at']) < time() - 900) {
            $allowed[] = 'Cancelled';
        }
    } elseif ($st === 'Paid') {
        $allowed[] = 'Completed';
    }
    ?>
    <article class="card order-admin-card mb-4" id="order-<?= (int)$g['id'] ?>">
        <div class="order-admin-header">
            <div class="order-identification">
                <div class="order-id">Mã đơn: <strong><?= h($gid) ?></strong></div>
                <div class="order-meta">
                    <span><i class="fas fa-calendar-alt"></i> <?= h($g['created_at']) ?></span>
                    <span>Giao dịch: <?= h($g['transaction_code'] ?: '—') ?></span>
                    <span><?= h($method ?: 'Đơn cũ') ?></span>
                </div>
                <div class="order-buyer">
                    <strong>Người mua:</strong> <?= h($g['fullname'] ?: ($g['username'] ?? 'Chưa có thông tin')) ?>
                    <?php if (!empty($g['username'])): ?>
                        <span class="text-muted">(<?= h($g['username']) ?>)</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="order-actions">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#<?= h($modalId) ?>" <?= $selectedOrder === $gid ? 'data-auto-open="1"' : '' ?>>
                    <i class="fas fa-truck me-1"></i> Xem thông tin giao hàng
                </button>
                <form method="post" class="order-status-form" onsubmit="return confirm('Bạn đã đối chiếu giao dịch và xác nhận cập nhật trạng thái?')">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="group_id" value="<?= h($gid) ?>">
                    <select class="form-select" name="status" aria-label="Trạng thái đơn hàng">
                        <?php foreach ($statusOptions as $key => $label): ?>
                            <option value="<?= h($key) ?>" <?= $currentOption === $key ? 'selected' : '' ?> <?= !in_array($key, $allowed, true) ? 'disabled' : '' ?>>
                                <?= h($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary" <?= count($allowed) <= 1 ? 'disabled' : '' ?>>Lưu</button>
                </form>
                <?php if ($st === 'AwaitingVerification'): ?>
                    <small class="text-muted">Khách báo đã chuyển khoản; cần đối soát.</small>
                <?php elseif ($st === 'Success' || $method === 'LEGACY'): ?>
                    <small class="text-muted">Đơn lịch sử: kiểm tra giao dịch trước khi duyệt.</small>
                <?php elseif ($st === 'pending' && $method === 'VNPAY'): ?>
                    <small class="text-muted">Chờ VNPAY xác nhận; chỉ hủy sau đối soát hết hạn.</small>
                <?php endif; ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table order-products-table mb-0">
                <thead>
                    <tr>
                        <th>Sản phẩm</th><th class="text-end">Đơn giá</th><th class="text-center">SL</th><th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $i): ?>
                        <tr>
                            <td class="fw-bold"><?= h($i['display_name']) ?></td>
                            <td class="text-end"><?= money($i['total_amount']) ?></td>
                            <td class="text-center"><?= (int)$i['quantity'] ?></td>
                            <td class="text-end fw-bold text-primary"><?= money($i['total_amount'] * $i['quantity']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="order-admin-footer">
            <div>
                Trạng thái: <span class="order-status status-<?= h(status_style($st)) ?>"><?= h(status_label($st)) ?></span>
            </div>
            <div>Tổng tiền đơn: <strong><?= money($total) ?></strong></div>
        </div>
    </article>

    <div class="modal fade shipping-modal" id="<?= h($modalId) ?>" tabindex="-1" aria-labelledby="<?= h($modalId) ?>-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="<?= h($modalId) ?>-title"><i class="fas fa-truck me-2"></i> Thông tin giao hàng</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body">
                    <dl class="shipping-details">
                        <dt>Mã đơn</dt><dd><?= h($gid) ?></dd>
                        <dt>Người nhận</dt><dd><?= h($g['shipping_name'] ?: 'Chưa có dữ liệu') ?></dd>
                        <dt>Số điện thoại</dt><dd><?= h($g['shipping_phone'] ?: 'Chưa có dữ liệu') ?></dd>
                        <dt>Email tài khoản</dt><dd><?= h($g['email'] ?: 'Chưa có dữ liệu') ?></dd>
                    </dl>
                    <hr>
                    <strong>Địa chỉ giao hàng</strong>
                    <div class="shipping-address"><?= h($g['shipping_address'] ?: 'Đơn cũ chưa lưu địa chỉ giao hàng.') ?></div>
                    <strong>Ghi chú</strong>
                    <div class="shipping-address"><?= h($g['shipping_note'] ?: 'Không có ghi chú.') ?></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?php if (!$groups): ?>
    <div class="alert alert-info">Chưa có đơn hàng.</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const button = document.querySelector('[data-auto-open="1"]');
    if (button && typeof bootstrap !== 'undefined') {
        const target = document.querySelector(button.getAttribute('data-bs-target'));
        if (target) {
            new bootstrap.Modal(target).show();
        }
    }
});
</script>

<?php include 'admin-footer.php'; ?>

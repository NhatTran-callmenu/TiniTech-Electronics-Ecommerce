<?php
require 'order_helpers.php';
logged_in();
$uid=(int)$_SESSION['user_id'];
$groups=rows('SELECT o.* FROM orders o JOIN (SELECT MAX(id) id FROM orders WHERE user_id=? GROUP BY order_group_id) g ON o.id=g.id ORDER BY o.id DESC','i',$uid);
$pageTitle='Đơn hàng của tôi';
include 'header.php';
?>
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Lịch sử mua hàng</h2>
        <a href="index.php" class="btn btn-outline-success">Tiếp tục mua sắm</a>
    </div>
    <?php show_flash(); ?>
    <?php foreach ($groups as $g): $items=order_items($g['order_group_id'],$uid); ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <div class="row">
                <div class="col-md-7">
                    <strong>Mã đơn: <?= h($g['order_group_id']) ?></strong>
                    <div class="small text-muted">
                        <?= h($g['created_at']) ?>
                    </div>
                    <div>
                        <?= h($g['shipping_name']?:'Đơn cũ chưa có người nhận') ?>
                        ·
                        <?= h($g['shipping_phone']?:'—') ?>
                    </div>
                    <div>
                        Địa chỉ:
                        <?= h($g['shipping_address']?:'Chưa lưu địa chỉ') ?>
                    </div>
                    <div>
                        Ghi chú:
                        <?= h($g['shipping_note']?:'—') ?>
                    </div>
                </div>
                <div class="col-md-5 text-md-end">
                    <span class="store-order-status status-<?= h(status_style($g['status'])) ?>"><?= h(status_label($g['status'])) ?></span>
                    <?php if ($g['payment_method']==='QR' && $g['status']==='pending'): ?>
                    <div>
                        <a class="btn btn-sm btn-success mt-2" href="qr-payment.php?id=<?= rawurlencode($g['order_group_id']) ?>">Xem mã QR</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>SL</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $i): ?>
                    <tr>
                        <td><?= h($i['display_name']) ?></td>
                        <td><?= money($i['total_amount']) ?></td>
                        <td><?= (int)$i['quantity'] ?></td>
                        <td><?= money($i['total_amount']*$i['quantity']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer text-end">
            Tổng tiền đơn:
            <strong class="text-danger"><?= money(order_total($items)) ?></strong>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (!$groups): ?>
    <div class="alert alert-info">
        Bạn chưa có đơn hàng.
    </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>

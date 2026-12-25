<?php
require 'order_helpers.php';
require 'payment-settings.php';
logged_in();
$gid=is_string($_GET['id']??null)?$_GET['id']:'';
$uid=(int)$_SESSION['user_id'];
$items=order_items($gid,$uid);
if (!$items || $items[0]['payment_method']!=='QR') {
    http_response_code(404);
    exit('Không tìm thấy đơn hàng QR.');
}
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    if ($items[0]['status'] !== 'pending' || !qr_ready()) {
        flash('Đơn không còn chờ chuyển khoản.', 'danger');
        redirect('my-orders.php');
    }
    // Khách chỉ báo đã chuyển, không được tự xác nhận tiền đã vào tài khoản.
    db("UPDATE orders SET status='AwaitingVerification' WHERE order_group_id=? AND user_id=? AND payment_method='QR' AND status='pending'",'si',$gid,$uid);
    flash('Đã gửi yêu cầu đối soát. Cửa hàng sẽ xác nhận sau khi kiểm tra tiền thực nhận.');
    redirect('my-orders.php');
}
$total=order_total($items);
$first=$items[0];
$pageTitle='Thanh toán chuyển khoản';
include 'header.php';
?>
<div class="container py-5" style="max-width:620px">
    <div class="card p-4 text-center shadow-sm">
        <div class="text-primary fs-2 mb-2">
            <i class="fas fa-qrcode"></i>
        </div>
        <h3>Thanh toán chuyển khoản</h3>
        <p>
            Mã đơn
            <strong><?= h($gid) ?></strong>
        </p>
        <p>
            Số tiền:
            <strong class="text-danger"><?= money($total) ?></strong>
        </p>
        <?php if ($first['status']==='pending' && qr_ready()): ?>
        <?php
        $url='https://img.vietqr.io/image/'.rawurlencode(QR_BANK).'-'.rawurlencode(QR_ACCOUNT).'-compact2.png?'.http_build_query(['amount'=>$total,'addInfo'=>$gid,'accountName'=>QR_NAME]);
        ?>
        <img class="img-fluid mx-auto" style="max-width:300px" src="<?= h($url) ?>" alt="Mã QR chuyển khoản">
        <p class="mt-2">
            Ngân hàng:
            <?= h(QR_BANK) ?>
            · Tài khoản:
            <?= h(QR_ACCOUNT) ?>
            <br>
            Chủ tài khoản:
            <?= h(QR_NAME) ?>
            <br>
            Nội dung:
            <?= h($gid) ?>
        </p>
        <form method="post">
            <?php csrf_field(); ?>
            <button class="btn btn-success w-100">Tôi đã thanh toán — gửi đối soát</button>
        </form>
        <?php else: ?>
        <p><?= h(status_label($first['status'])) ?></p>
        <?php endif; ?>
        <a class="btn btn-outline-secondary mt-3" href="my-orders.php">Quay lại đơn hàng</a>
    </div>
</div>
<?php include 'footer.php'; ?>

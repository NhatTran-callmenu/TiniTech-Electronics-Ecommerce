<?php
require_once 'order_helpers.php';
require_once 'store_helpers.php';
require_once 'payment-settings.php';
require_once 'vnpay_config.php';
$_SESSION['cart']??=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    $id=(int)value('id');
    $action=value('action');
    if ($action==='remove') unset($_SESSION['cart'][$id]);
    elseif ($action==='minus' && isset($_SESSION['cart'][$id])) {
        if (--$_SESSION['cart'][$id]<=0) unset($_SESSION['cart'][$id]);
    }
    elseif (in_array($action,['add','plus'],true)) {
        $qty=$action==='add' && isset($_POST['quantity'])?filter_var($_POST['quantity'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]):1;
        $p=one('SELECT quantity FROM products WHERE id=? AND is_active=1','i',$id);
        $current=(int)($_SESSION['cart'][$id]??0);
        if (!$qty || !$p || $qty>(int)$p['quantity']-$current) flash('Số lượng vượt quá tồn kho.','danger');
        else {
            $_SESSION['cart'][$id]=$current+$qty;
            flash('Đã cập nhật giỏ hàng.');
        }
    }
    redirect('cart.php');
}
$lines=cart_lines();
$total=0;
$valid=(bool)$lines;
foreach ($lines as $p) {
    $total+=(int)$p['price']*$p['buy'];
    $valid=$valid&&$p['valid'];
}
$u=!empty($_SESSION['user_id'])?one('SELECT fullname,phone FROM users WHERE id=?','i',(int)$_SESSION['user_id']):null;
$pageTitle='Giỏ hàng';
include 'header.php';
?>
<section class="bg-light py-5">
    <div class="container">
        <div class="mb-4">
            <a href="shop.php" class="text-success">
                <i class="fas fa-arrow-left"></i>
                Tiếp tục mua sắm
            </a>
            <h1 class="h2 mt-3">Giỏ hàng của bạn</h1>
        </div>
        <?php show_flash(); ?>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lines as $p): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php render_photo($p['image'],$p['name'],'cart-photo'); ?>
                                            <div>
                                                <a class="text-dark text-decoration-none fw-bold" href="<?= h(product_link($p['id'])) ?>"><?= h($p['name']) ?></a>
                                                <?php if (!$p['valid']): ?>
                                                <small class="text-danger d-block">Chỉ còn <?= (int)$p['quantity'] ?> sản phẩm.</small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-nowrap"><?= money($p['price']) ?></td>
                                    <td>
                                        <form method="post" class="d-flex align-items-center gap-2">
                                            <?php csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                            <button class="btn btn-sm btn-outline-secondary" name="action" value="minus" aria-label="Giảm">−</button>
                                            <?= $p['buy'] ?>
                                            <button class="btn btn-sm btn-outline-secondary" name="action" value="plus" aria-label="Tăng">+</button>
                                        </form>
                                    </td>
                                    <td class="text-nowrap text-success fw-bold"><?= money($p['price']*$p['buy']) ?></td>
                                    <td>
                                        <form method="post">
                                            <?php csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                            <button class="btn btn-sm btn-outline-danger" name="action" value="remove" aria-label="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (!$lines): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        Giỏ hàng đang trống.
                                        <br>
                                        <a class="btn btn-success mt-3" href="shop.php">Khám phá sản phẩm</a>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4">
                    <h2 class="h4">Tổng đơn hàng</h2>
                    <div class="d-flex justify-content-between align-items-center my-3">
                        <span>Tạm tính</span>
                        <strong class="text-success fs-4"><?= money($total) ?></strong>
                    </div>
                    <?php if ($u): ?>
                    <hr>
                    <h3 class="h5">Thông tin giao hàng</h3>
                    <form method="post" action="checkout.php">
                        <?php csrf_field(); ?>
                        <label class="form-label mt-2" for="shipping_name">Họ tên người nhận *</label>
                        <input id="shipping_name" name="shipping_name" class="form-control" required maxlength="100" value="<?= h($u['fullname']??'') ?>">
                        <label class="form-label mt-2" for="shipping_phone">Số điện thoại *</label>
                        <input id="shipping_phone" name="shipping_phone" type="tel" class="form-control" required maxlength="20" pattern="[+]?[0-9]{9,15}" placeholder="9–15 chữ số" value="<?= h(phone_valid((string)($u['phone']??'')) ? $u['phone'] : '') ?>">
                        <label class="form-label mt-2" for="shipping_address">Địa chỉ giao hàng *</label>
                        <textarea id="shipping_address" name="shipping_address" class="form-control" required maxlength="500" placeholder="Số nhà, đường, phường/xã, tỉnh/thành phố"></textarea>
                        <label class="form-label mt-2" for="shipping_note">Ghi chú</label>
                        <textarea id="shipping_note" name="shipping_note" class="form-control" maxlength="500"></textarea>
                        <h3 class="h5 mt-4">Phương thức thanh toán</h3>
                        <div class="d-grid gap-2 mt-3">
                            <button class="btn btn-success" formaction="vnpay_create.php" <?= $valid&&vnp_ready()?'':'disabled' ?>>
                                <i class="fas fa-credit-card me-2"></i>
                                Thanh toán qua VNPAY
                            </button>
                            <button class="btn btn-outline-success" <?= $valid&&qr_ready()?'':'disabled' ?>>
                                <i class="fas fa-qrcode me-2"></i>
                                Thanh toán qua mã QR
                            </button>
                        </div>
                        <?php if (!qr_ready() || !vnp_ready()): ?>
                        <small class="text-muted d-block mt-2">Phương thức chưa được cấu hình sẽ không khả dụng.</small>
                        <?php endif; ?>
                    </form>
                    <?php else: ?>
                    <p>Đăng nhập để nhập thông tin giao hàng và thanh toán.</p>
                    <a href="login.php?next=cart" class="btn btn-success w-100">Đăng nhập để tiếp tục</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>

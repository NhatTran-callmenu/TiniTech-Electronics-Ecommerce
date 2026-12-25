<?php
require 'store_helpers.php';
$p=one('SELECT * FROM products WHERE id=? AND is_active=1','i',(int)get_text('id','0'));
if (!$p) {
    http_response_code(404);
    $pageTitle='Không tìm thấy sản phẩm';
    include 'header.php';
    echo '<div class="container py-5">Sản phẩm không tồn tại. <a href="shop.php">Quay lại cửa hàng</a>.</div>';
    include 'footer.php';
    exit;
}
$related=rows('SELECT * FROM products WHERE is_active=1 AND category=? AND id<>? ORDER BY (quantity>0) DESC,id DESC LIMIT 4','si',$p['category'],(int)$p['id']);
$pageTitle=$p['name'];
include 'header.php';
?>
<div class="bg-light py-5">
    <div class="container">
        <p class="small text-muted mb-4">
            <a href="index.php" class="text-success">Trang chủ</a>
            /
            <a href="shop.php" class="text-success">Cửa hàng</a>
            /
            <?= h($p['category']) ?>
        </p>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="detail-image">
                    <?php render_photo($p['image'],$p['name']); ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 h-100 p-4">
                    <p class="text-muted small mb-2"><?= h($p['category']) ?> · <?= h($p['brand']) ?></p>
                    <h1 class="h2"><?= h($p['name']) ?></h1>
                    <div class="product-price fs-3 my-3">
                        <?= money($p['price']) ?>
                    </div>
                    <span class="<?= (int)$p['quantity']>0?'text-success':'text-danger' ?> mb-3"><?= (int)$p['quantity']>0?'Còn '.(int)$p['quantity'].' sản phẩm':'Hết hàng' ?></span>
                    <h5 class="mt-2">Mô tả sản phẩm</h5>
                    <p style="white-space:pre-line"><?= h($p['description']?:'Đang cập nhật mô tả.') ?></p>
                    <form method="post" action="cart.php" class="mt-3">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                        <div class="row align-items-end g-2">
                            <div class="col-4">
                                <label for="qty" class="form-label">Số lượng</label>
                                <input id="qty" name="quantity" type="number" class="form-control" min="1" max="<?= max(1,(int)$p['quantity']) ?>" value="1" <?= (int)$p['quantity']>0?'':'disabled' ?> required>
                            </div>
                            <div class="col-8">
                                <button class="btn btn-success w-100" <?= (int)$p['quantity']>0?'':'disabled' ?>>
                                    <i class="fas fa-cart-plus me-1"></i>
                                    Thêm vào giỏ hàng
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="border-top mt-4 pt-3">
                        <a href="guarantee.php" class="text-success">
                            <i class="fas fa-shield-alt me-1"></i>
                            Chính sách bảo hành
                        </a>
                        <span class="text-muted mx-2">·</span>
                        <a href="contact.php" class="text-success">Hỗ trợ mua hàng</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($related): ?>
<section class="container py-5">
    <h2 class="section-title mb-4">Sản phẩm liên quan</h2>
    <div class="row g-3">
        <?php foreach ($related as $r): ?>
        <div class="col-6 col-lg-3">
            <?php store_card($r); ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php include 'footer.php'; ?>

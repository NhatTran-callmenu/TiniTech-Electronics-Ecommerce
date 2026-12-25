<?php
require_once 'store_helpers.php';

if (isset($_GET['keyword']) || isset($_GET['reset'])) {
    redirect(shop_link(['keyword' => get_text('keyword')]));
}

$cats = category_list();
$latest = rows("SELECT * FROM products WHERE is_active=1 ORDER BY (quantity>0) DESC,id DESC LIMIT 8");
$best = rows(
    "SELECT p.*,s.sold FROM products p JOIN
    (SELECT product_id,SUM(quantity) sold FROM orders WHERE status='Completed' GROUP BY product_id) s
    ON p.id=s.product_id WHERE p.is_active=1 ORDER BY s.sold DESC LIMIT 4"
);
$budget = rows("SELECT * FROM products WHERE is_active=1 AND quantity>0 AND price>0 ORDER BY price ASC LIMIT 4");
$pageTitle = 'Trang chủ';
include 'header.php';
?>

<section class="container hero-shell">
    <div class="store-hero">
        <div class="hero-row row g-0 align-items-center">
            <div class="col-lg-6 hero-copy">
                <h1>CÔNG NGHỆ<br>CHO MỌI NHU CẦU.<br><span>HIỆU NĂNG VƯỢT TRỘI.</span></h1>
                <p>Khám phá laptop, PC gaming, màn hình và phụ kiện công nghệ tại TiniTech.</p>
                <div class="hero-actions d-flex flex-wrap gap-3">
                    <a href="shop.php" class="btn btn-success btn-lg">
                        Mua sắm ngay <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="#categories" class="btn btn-hero-outline btn-lg">
                        Khám phá danh mục
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-image">
                <div class="hero-glow"></div>
                <div class="hero-plinth"></div>
                <?php render_photo('pc.png', 'Máy tính gaming', 'hero-product'); ?>
            </div>
        </div>
        <div class="hero-services row g-0">
            <a class="col-6 col-lg-3 service-item" href="shop.php">
                <i class="fas fa-box-open"></i>
                <span><strong>Sản phẩm chính hãng</strong><small>Danh mục thiết bị đa dạng</small></span>
            </a>
            <a class="col-6 col-lg-3 service-item" href="guarantee.php">
                <i class="fas fa-shield-alt"></i>
                <span><strong>Chính sách bảo hành</strong><small>Thông tin minh bạch</small></span>
            </a>
            <a class="col-6 col-lg-3 service-item" href="my-orders.php">
                <i class="fas fa-truck"></i>
                <span><strong>Theo dõi đơn hàng</strong><small>Kiểm tra lịch sử mua sắm</small></span>
            </a>
            <a class="col-6 col-lg-3 service-item" href="contact.php">
                <i class="fas fa-headset"></i>
                <span><strong>Hỗ trợ khách hàng</strong><small>Liên hệ tư vấn</small></span>
            </a>
        </div>
    </div>
</section>

<section class="container store-section" id="categories">
    <div class="section-heading d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="section-title">Danh mục sản phẩm</h2>
        <a class="section-link" href="shop.php">Tất cả danh mục <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3">
        <?php foreach ($cats as $cat): ?>
            <?php
            $sample = one(
                'SELECT image,name FROM products WHERE category=? AND is_active=1 AND image IS NOT NULL ORDER BY quantity DESC,id ASC LIMIT 1',
                's',
                $cat['category']
            );
            ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a class="category-card" href="<?= h(shop_link(['category' => $cat['category']])) ?>">
                    <?php render_photo($sample['image'] ?? '', $cat['category'], 'category-photo'); ?>
                    <strong><?= h($cat['category']) ?></strong>
                    <small><?= (int)$cat['n'] ?> sản phẩm</small>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container store-section" id="best-sellers">
    <div class="section-heading d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="section-title">Sản phẩm bán chạy</h2>
        <a class="section-link" href="shop.php">Xem cửa hàng <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3 g-lg-4">
        <?php foreach ($best as $p): ?>
            <div class="col-6 col-lg-3">
                <?php store_card($p); ?>
            </div>
        <?php endforeach; ?>
        <?php if (!$best): ?>
            <div class="col-12"><p class="text-muted">Chưa có dữ liệu bán chạy.</p></div>
        <?php endif; ?>
    </div>
</section>

<section class="container store-section" id="new-arrivals">
    <div class="section-heading d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h2 class="section-title">Sản phẩm mới</h2>
        <a class="section-link" href="shop.php">Xem tất cả <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3 g-lg-4">
        <?php foreach ($latest as $p): ?>
            <div class="col-6 col-lg-3">
                <?php store_card($p); ?>
            </div>
        <?php endforeach; ?>
        <?php if (!$latest): ?>
            <div class="col-12"><p>Chưa có sản phẩm.</p></div>
        <?php endif; ?>
    </div>
</section>

<?php if ($budget): ?>
    <section class="container store-section">
        <div class="section-heading d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h2 class="section-title">Giá dễ tiếp cận</h2>
            <a class="section-link" href="<?= h(shop_link(['sort' => 'price-asc'])) ?>">
                Xem thêm <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3 g-lg-4">
            <?php foreach ($budget as $p): ?>
                <div class="col-6 col-lg-3">
                    <?php store_card($p); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>

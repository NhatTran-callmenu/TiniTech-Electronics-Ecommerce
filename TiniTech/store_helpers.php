<?php
require_once __DIR__.'/config.php';
/** Only use an existing image from the uploads directory. */
function product_photo($name): ?string {
    $name = basename((string)$name);
    if ($name === '' || !preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $name)
    || !is_file(__DIR__.'/uploads/'.$name)) {
        return null;
    }
    return 'uploads/'.rawurlencode($name);
}
function render_photo($name, $alt, $class='store-photo'): void {
    $url=product_photo($name);
    if ($url) {
        echo '<img src="'.h($url).'" alt="'.h($alt).'" class="'.h($class).'">';
    }
    else {
        echo '<div class="photo-placeholder '.h($class).'" role="img" aria-label="Chưa có ảnh"><i class="fas fa-box-open"></i><small>Chưa có ảnh</small></div>';
    }
}
function get_text($key, $default=''): string {
    return is_string($_GET[$key]??null) ? trim($_GET[$key]) : $default;
}
function store_cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart']??[]));
}
function category_list(): array {
    return rows("SELECT category,COUNT(*) AS n FROM products WHERE is_active=1 AND category IS NOT NULL AND category<>'' GROUP BY category ORDER BY category");
}
function product_link($id): string {
    return 'detail.php?id='.(int)$id;
}
function shop_link(array $params=[]): string {
    return 'shop.php'.($params?'?'.http_build_query(array_filter($params,static fn($v)=>$v!==''&&$v!==null)):'');
}
function store_card(array $p): void {
    $inStock=(int)$p['quantity']>0;
    ?>
<article class="card product-card h-100">
    <a class="product-image" href="<?= h(product_link($p['id'])) ?>">
        <?php render_photo($p['image'],$p['name']); ?>
    </a>
    <div class="card-body d-flex flex-column">
        <div class="product-meta">
            <?= h($p['category']??'') ?>
            <?= !empty($p['brand'])?' · '.h($p['brand']):'' ?>
        </div>
        <a class="product-name" href="<?= h(product_link($p['id'])) ?>"><?= h($p['name']) ?></a>
        <div class="product-price">
            <?= money($p['price']) ?>
        </div>
        <small class="<?= $inStock?'text-success':'text-muted' ?> stock-text"><?= $inStock?'Còn hàng':'Hết hàng' ?></small>
        <form class="mt-auto pt-3" action="cart.php" method="post">
            <?php csrf_field(); ?>
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <input type="hidden" name="action" value="add">
            <button class="btn btn-success w-100" <?= $inStock?'':'disabled' ?>>
                <i class="fas fa-cart-plus me-1"></i>
                Thêm vào giỏ
            </button>
        </form>
    </div>
</article>
<?php
}

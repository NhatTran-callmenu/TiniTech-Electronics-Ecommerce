<?php
require 'store_helpers.php';
$keyword=get_text('keyword');
$cat=get_text('category');
$brand=get_text('brand');
$sort=get_text('sort','new');
$range=get_text('price');
$page=max(1,(int)get_text('page','1'));
$per=12;
$catOptions=category_list();
$brandOptions=rows("SELECT DISTINCT brand FROM products WHERE is_active=1 AND brand IS NOT NULL AND brand<>'' ORDER BY brand");
$sortOptions=['new'=>'Mới nhất','price-asc'=>'Giá thấp → cao','price-desc'=>'Giá cao → thấp','name'=>'Tên A–Z'];
$order=['new'=>'id DESC','price-asc'=>'price ASC,id DESC','price-desc'=>'price DESC,id DESC','name'=>'name ASC,id DESC'][$sort]??'id DESC';
$ranges=['under-1m'=>[0,1000000],'1-10m'=>[1000000,10000000],'10-25m'=>[10000000,25000000],'over-25m'=>[25000000,null]];
$rangeLabels=['under-1m'=>'Dưới 1 triệu','1-10m'=>'1 – dưới 10 triệu','10-25m'=>'10 – dưới 25 triệu','over-25m'=>'Từ 25 triệu'];
$where='WHERE is_active=1';
$types='';
$args=[];
if ($keyword!=='') {
    $where.=" AND CONCAT_WS(' ',name,category,brand,description) LIKE ?";
    $types.='s';
    $args[]='%'.$keyword.'%';
}
if ($cat!=='') {
    $where.=' AND category=?';
    $types.='s';
    $args[]=$cat;
}
if ($brand!=='') {
    $where.=' AND brand=?';
    $types.='s';
    $args[]=$brand;
}
if (isset($ranges[$range])) {
    [$low,$high]=$ranges[$range];
    $where.=' AND price>=?';
    $types.='i';
    $args[]=$low;
    if ($high!==null){
        $where.=' AND price<?';
        $types.='i';
        $args[]=$high;
    }
}
$count=(int)(one("SELECT COUNT(*) AS n FROM products ".$where,$types,...$args)['n']??0);
$pages=max(1,(int)ceil($count/$per));
$page=min($page,$pages);
$offset=($page-1)*$per;
$list=rows("SELECT * FROM products $where ORDER BY $order LIMIT ?,?",$types.'ii',...array_merge($args,[$offset,$per]));
$params=['keyword'=>$keyword,'category'=>$cat,'brand'=>$brand,'price'=>$range,'sort'=>$sort];
$pageTitle='Cửa hàng';
include 'header.php';
?>
<section class="shop-heading">
    <div class="container">
        <div class="small text-muted">
            <a class="text-success" href="index.php">Trang chủ</a>
            / Cửa hàng
        </div>
        <h1 class="mt-2">Cửa hàng linh kiện & thiết bị</h1>
        <p class="mb-0 text-muted"><?= $cat!==''?h($cat).' · ':'' ?><?= $count ?> sản phẩm phù hợp</p>
    </div>
</section>
<div class="container pb-5">
    <div class="row g-4">
        <aside class="col-lg-3">
            <form action="shop.php" method="get" class="shop-filter">
                <h3>
                    <i class="fas fa-sliders-h me-1 text-success"></i>
                    Bộ lọc
                </h3>
                <label for="keyword">Tìm sản phẩm</label>
                <input id="keyword" name="keyword" class="form-control" value="<?= h($keyword) ?>" placeholder="Tên sản phẩm hoặc hãng">
                <label for="category">Danh mục</label>
                <select class="form-select" id="category" name="category">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($catOptions as $c): ?>
                    <option value="<?= h($c['category']) ?>" <?= $cat===$c['category']?'selected':'' ?>><?= h($c['category']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="brand">Thương hiệu</label>
                <select class="form-select" id="brand" name="brand">
                    <option value="">Tất cả hãng</option>
                    <?php foreach ($brandOptions as $b): ?>
                    <option value="<?= h($b['brand']) ?>" <?= $brand===$b['brand']?'selected':'' ?>><?= h($b['brand']) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="price">Khoảng giá</label>
                <select class="form-select" id="price" name="price">
                    <option value="">Tất cả mức giá</option>
                    <?php foreach ($rangeLabels as $k=>$l): ?>
                    <option value="<?= h($k) ?>" <?= $range===$k?'selected':'' ?>><?= h($l) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="sort">Sắp xếp</label>
                <select class="form-select" id="sort" name="sort">
                    <?php foreach ($sortOptions as $k=>$l): ?>
                    <option value="<?= h($k) ?>" <?= $sort===$k?'selected':'' ?>><?= h($l) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-success">Áp dụng bộ lọc</button>
                    <a href="shop.php" class="btn btn-outline-secondary">Xóa bộ lọc</a>
                </div>
            </form>
        </aside>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h4 mb-0"><?= $keyword!==''?'Kết quả: '.h($keyword):($cat!==''?h($cat):'Tất cả sản phẩm') ?></h2>
                <span class="text-muted small"><?= $count ?> kết quả</span>
            </div>
            <div class="row g-3 g-xl-4">
                <?php foreach ($list as $p): ?>
                <div class="col-6 col-xl-4">
                    <?php store_card($p); ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php if (!$list): ?>
            <div class="py-5 text-center">
                <i class="fas fa-search fa-2x text-muted mb-3"></i>
                <p>Không tìm thấy sản phẩm phù hợp.</p>
                <a class="btn btn-outline-success" href="shop.php">Xóa bộ lọc</a>
            </div>
            <?php endif; ?>
            <?php if ($pages>1): ?>
            <nav aria-label="Phân trang" class="mt-4">
                <ul class="pagination justify-content-end flex-wrap">
                    <?php if ($page>1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= h(shop_link($params+['page'=>$page-1])) ?>">Trước</a>
                    </li>
                    <?php endif; ?>
                    <?php
                    for ($i=max(1,$page-2);$i<=min($pages,$page+2);$i++):
                    ?>
                    <li class="page-item <?= $i===$page?'active':'' ?>">
                        <a class="page-link" href="<?= h(shop_link($params+['page'=>$i])) ?>"><?= $i ?></a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($page<$pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= h(shop_link($params+['page'=>$page+1])) ?>">Sau</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>

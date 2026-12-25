<?php
require_once 'store_helpers.php';
$articles=rows('SELECT * FROM posts ORDER BY created_at DESC,id DESC');
$pageTitle='Tin tức';
include 'header.php';
?>
<section class="shop-heading">
    <div class="container">
        <h1>Tin tức công nghệ</h1>
        <p class="text-muted mb-0">Bài viết và cập nhật từ TiniTech</p>
    </div>
</section>
<section class="container pb-5">
    <div class="row g-4">
        <?php foreach ($articles as $a): ?>
        <div class="col-sm-6 col-lg-4">
            <article class="card h-100 shadow-sm border-0">
                <a href="blog-detail.php?id=<?= (int)$a['id'] ?>">
                    <?php render_photo($a['image'],$a['title'],'article-image'); ?>
                </a>
                <div class="card-body">
                    <small class="text-muted"><?= h(date('d/m/Y',strtotime($a['created_at']))) ?></small>
                    <h2 class="h5 mt-2">
                        <a class="text-dark text-decoration-none" href="blog-detail.php?id=<?= (int)$a['id'] ?>"><?= h($a['title']) ?></a>
                    </h2>
                    <a href="blog-detail.php?id=<?= (int)$a['id'] ?>" class="text-success">
                        Đọc bài viết
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if (!$articles): ?>
    <p class="text-center py-5">Chưa có bài viết.</p>
    <?php endif; ?>
</section>
<?php include 'footer.php'; ?>

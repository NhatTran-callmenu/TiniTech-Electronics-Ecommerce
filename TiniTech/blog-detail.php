<?php
require_once 'store_helpers.php';
$a=one('SELECT * FROM posts WHERE id=?','i',(int)get_text('id'));
if (!$a) {
    http_response_code(404);
}
$pageTitle=$a['title']??'Không tìm thấy bài viết';
include 'header.php';
?>
<section class="container py-5" style="max-width:900px">
    <a class="text-success" href="blog.php">
        <i class="fas fa-arrow-left"></i>
        Tất cả bài viết
    </a>
    <?php if ($a): ?>
    <article class="mt-4">
        <h1 class="h2"><?= h($a['title']) ?></h1>
        <p class="text-muted"><?= h(date('d/m/Y H:i',strtotime($a['created_at']))) ?></p>
        <?php if (product_photo($a['image'])): ?>
        <?php render_photo($a['image'],$a['title'],'img-fluid my-3'); ?>
        <?php endif; ?>
        <div class="lh-lg" style="white-space:pre-wrap;overflow-wrap:anywhere">
            <?= h($a['content']) ?>
        </div>
    </article>
    <?php else: ?>
    <p class="py-5">Bài viết không tồn tại.</p>
    <?php endif; ?>
</section>
<?php include 'footer.php'; ?>

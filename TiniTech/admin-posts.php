<?php
require_once 'store_helpers.php';
protectAdmin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    $saved=null;
    try {
        $id=(int)value('id');
        $action=value('action');
        if ($action==='delete') {
            db('DELETE FROM posts WHERE id=?','i',$id);
            flash('Đã xóa bài viết.');
        }
        elseif (in_array($action,['create','update'],true)) {
            $title=checked_text('title',255,'Tiêu đề');
            $content=checked_text('content',15000,'Nội dung');
            $old=$action==='update'?one('SELECT * FROM posts WHERE id=?','i',$id):null;
            if ($action==='update'&&!$old) throw new DomainException('Không tìm thấy bài viết.');
            $image=$old['image']??null;
            $file=$_FILES['image']??null;
            if ($file && $file['error']!==UPLOAD_ERR_NO_FILE) {
                if ($file['error']!==UPLOAD_ERR_OK || $file['size']>5*1024*1024 || !is_uploaded_file($file['tmp_name'])) throw new DomainException('Ảnh lỗi hoặc vượt 5 MB.');
                $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
                $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$mime]??null;
                if (!$ext||!getimagesize($file['tmp_name'])) throw new DomainException('Ảnh không hợp lệ.');
                $image=bin2hex(random_bytes(16)).'.'.$ext;
                $saved=__DIR__.'/uploads/'.$image;
                if (!move_uploaded_file($file['tmp_name'],$saved)) throw new DomainException('Không lưu được ảnh.');
            }
            if ($action==='update') db('UPDATE posts SET title=?,content=?,image=? WHERE id=?','sssi',$title,$content,$image,$id);
            else db('INSERT INTO posts(title,content,image) VALUES(?,?,?)','sss',$title,$content,$image);
            flash($action==='update'?'Đã cập nhật bài viết.':'Đã thêm bài viết.');
        }
        else throw new DomainException('Thao tác không hợp lệ.');
    }
    catch(Throwable $e) {
        if ($saved&&is_file($saved)) unlink($saved);
        flash(error_message($e),'danger');
    }
    redirect('admin-posts.php');
}
$edit=isset($_GET['edit'])?one('SELECT * FROM posts WHERE id=?','i',(int)get_text('edit')):null;
$showForm=isset($_GET['add'])||$edit;
$articles=rows('SELECT * FROM posts ORDER BY id DESC');
$adminTitle='Quản lý bài viết';
include 'admin-header.php';
?>
<div class="page-heading">
    <div>
        <h1>Quản lý bài viết</h1>
        <p>Cập nhật nội dung trang Tin tức</p>
    </div>
    <a href="admin-posts.php?add=1" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Thêm bài viết
    </a>
</div>
<?php show_flash(); ?>
<?php if ($showForm): ?>
<div class="card p-4 mb-4">
    <h2><?= $edit?'Sửa bài viết':'Thêm bài viết' ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="<?= $edit?'update':'create' ?>">
        <input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
        <label for="title" class="form-label mt-3">Tiêu đề</label>
        <input id="title" name="title" class="form-control" required maxlength="255" value="<?= h($edit['title']??'') ?>">
        <label for="content" class="form-label mt-3">Nội dung</label>
        <textarea id="content" name="content" class="form-control" rows="8" maxlength="15000" required><?= h($edit['content']??'') ?></textarea>
        <label class="form-label mt-3" for="image">Ảnh (tối đa 5 MB; bỏ trống để giữ ảnh cũ)</label>
        <?php if ($edit&&product_photo($edit['image'])): ?>
        <?php render_photo($edit['image'],'Ảnh bài viết','d-block mb-2 img-thumbnail'); ?>
        <?php endif; ?>
        <input id="image" name="image" type="file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary">Lưu bài viết</button>
            <a href="admin-posts.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
<?php endif; ?>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tiêu đề</th>
                    <th>Ảnh</th>
                    <th>Ngày đăng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $a): ?>
                <tr>
                    <td><?= (int)$a['id'] ?></td>
                    <td><?= h($a['title']) ?></td>
                    <td>
                        <?php if ($url=product_photo($a['image'])): ?>
                        <img src="<?= h($url) ?>" width="60" height="45" style="object-fit:contain" alt="">
                        <?php endif; ?>
                    </td>
                    <td><?= h($a['created_at']) ?></td>
                    <td class="text-nowrap">
                        <a href="blog-detail.php?id=<?= (int)$a['id'] ?>" class="btn btn-sm btn-secondary">Xem</a>
                        <a class="btn btn-sm btn-outline-primary" href="admin-posts.php?edit=<?= (int)$a['id'] ?>">Sửa</a>
                        <form class="d-inline" method="post" onsubmit="return confirm('Xóa bài viết này?')">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" name="action" value="delete">Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$articles): ?>
                <tr>
                    <td colspan="5">Chưa có bài viết.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'admin-footer.php'; ?>

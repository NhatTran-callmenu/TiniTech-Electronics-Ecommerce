<?php
// Form dùng chung, được gọi từ add-product.php và edit-product.php.
require_once 'config.php';
protectAdmin();
$id=(int)($_GET['id']??0);
$p=$id?one('SELECT * FROM products WHERE id=? AND is_active=1','i',$id):null;
if ($id && !$p) {
    flash('Không tìm thấy sản phẩm.','danger');
    redirect('admin-products.php');
}
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    $savedFile=null;
    try {
        $name=checked_text('name',255,'Tên sản phẩm');
        $category=checked_text('category',255,'Phân loại');
        $brand=checked_text('brand',255,'Hãng');
        $description=checked_text('description',10000,'Mô tả',false);
        $price=value('price');
        $qty=value('quantity');
        if (!preg_match('/^[0-9]{1,8}$/D',$price)||(int)$price<=0 || !preg_match('/^[0-9]{1,9}$/D',$qty)) throw new DomainException('Giá và số lượng không hợp lệ.');
        $image=$p['image']??'';
        $file=$_FILES['image']??null;
        if ($file && $file['error']!==UPLOAD_ERR_NO_FILE) {
            if ($file['error']!==UPLOAD_ERR_OK || $file['size']>5*1024*1024 || !is_uploaded_file($file['tmp_name'])) throw new DomainException('Ảnh lỗi hoặc lớn hơn 5 MB.');
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$mime]??null;
            if (!$ext || !getimagesize($file['tmp_name'])) throw new DomainException('Chỉ nhận JPG, PNG, WEBP, GIF.');
            $image=bin2hex(random_bytes(16)).'.'.$ext;
            $savedFile=__DIR__.'/uploads/'.$image;
            if (!is_dir(__DIR__.'/uploads') && !mkdir(__DIR__.'/uploads',0755,true)) throw new DomainException('Không tạo được thư mục ảnh.');
            if (!move_uploaded_file($file['tmp_name'],$savedFile)) throw new DomainException('Không lưu được ảnh.');
        }
        if ($id) {
            $conn->begin_transaction();
            $current=one('SELECT quantity FROM products WHERE id=? AND is_active=1 FOR UPDATE','i',$id);
            if (!$current) throw new DomainException('Sản phẩm không còn tồn tại.');
            if ((int)$current['quantity']!==(int)value('original_quantity')) throw new DomainException('Kho đã thay đổi. Vui lòng tải lại trang rồi sửa.');
            db('UPDATE products SET name=?,category=?,brand=?,price=?,quantity=?,image=?,description=? WHERE id=?','sssiissi',$name,$category,$brand,(int)$price,(int)$qty,$image,$description,$id);
            $conn->commit();
        }
        else {
            db('INSERT INTO products(name,category,brand,price,quantity,image,description,is_active) VALUES(?,?,?,?,?,?,?,1)','sssiiss',$name,$category,$brand,(int)$price,(int)$qty,$image,$description);
        }
        flash($id?'Đã cập nhật sản phẩm.':'Đã thêm sản phẩm.');
        redirect('admin-products.php');
    }
    catch (Throwable $e) {
        $conn->rollback();
        if ($savedFile && is_file($savedFile)) unlink($savedFile);
        $error=error_message($e);
    }
}
$adminTitle=$id?'Sửa sản phẩm':'Thêm sản phẩm';
$activeAdmin='admin-products.php';
include 'admin-header.php';
?>
<div class="container py-5" style="max-width:800px">
    <div class="card shadow-sm p-4">
        <h3><?= $id?'Sửa sản phẩm':'Thêm sản phẩm mới' ?></h3>
        <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= h($error) ?>
        </div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <?php csrf_field(); ?>
            <?php if ($id): ?>
            <input type="hidden" name="original_quantity" value="<?= (int)($_POST['original_quantity']??$p['quantity']) ?>">
            <?php endif; ?>
            <?php
            foreach (['name'=>'Tên sản phẩm','category'=>'Phân loại','brand'=>'Hãng sản xuất','price'=>'Giá bán (VNĐ)','quantity'=>'Số lượng còn lại'] as $key=>$label):
            ?>
            <div class="<?= $key==='name'?'col-12':'col-md-6' ?>">
                <label class="form-label" for="<?= $key ?>"><?= $label ?></label>
                <input
                    id="<?= $key ?>"
                    class="form-control"
                    name="<?= $key ?>"
                    value="<?= h($_POST[$key]??(($key==='price' && isset($p[$key]) ? (int)$p[$key] : ($p[$key]??($key==='quantity'?0:''))))) ?>"
                    <?= in_array($key,['price','quantity'],true)?'type="number" step="1" min="'.($key==='price'?1:0).'"':'maxlength="255"' ?> <?= $key==='category'?'list="cats"':($key==='brand'?'list="brands"':'') ?> required>
            </div>
            <?php endforeach; ?>
            <datalist id="cats">
                <?php
                foreach (array_unique(array_merge(['Laptop','PC','Chuột','Bàn phím','Màn hình','Tai nghe'],array_column(rows('SELECT DISTINCT category FROM products WHERE category IS NOT NULL'),'category'))) as $v):
                ?>
                <option value="<?= h($v) ?>">
                    <?php endforeach; ?>
                </datalist>
                <datalist id="brands">
                    <?php
                    foreach (array_unique(array_merge(['Dell','HP','Apple','Asus','Acer','Lenovo','MSI','Logitech','Razer'],array_column(rows('SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL'),'brand'))) as $v):
                    ?>
                    <option value="<?= h($v) ?>">
                        <?php endforeach; ?>
                    </datalist>
                    <div class="col-12">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="4" maxlength="10000"><?= h($_POST['description']??$p['description']??'') ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ảnh sản phẩm (tối đa 5 MB, bỏ trống để giữ ảnh cũ)</label>
                        <?php if (!empty($p['image'])): ?>
                        <div>
                            <img src="uploads/<?= rawurlencode(basename($p['image'])) ?>" alt="" width="100">
                        </div>
                        <?php endif; ?>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="form-control">
                    </div>
                    <div>
                        <button class="btn btn-success">Lưu sản phẩm</button>
                        <a href="admin-products.php" class="btn btn-outline-secondary">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
        <?php include 'admin-footer.php'; ?>

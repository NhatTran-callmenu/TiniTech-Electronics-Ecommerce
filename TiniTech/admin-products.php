<?php
require_once 'store_helpers.php';
protectAdmin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    try {
        $id=(int)value('id');
        $qty=value('quantity');
        if (value('action')==='restore') {
            db('UPDATE products SET is_active=1 WHERE id=? AND is_active=0','i',$id);
            flash('Đã mở lại sản phẩm.');
            redirect('admin-products.php');
        }
        if (!preg_match('/^[0-9]{1,9}$/D',$qty)) throw new DomainException('Số lượng không hợp lệ.');
        $conn->begin_transaction();
        $current=one('SELECT quantity FROM products WHERE id=? AND is_active=1 FOR UPDATE','i',$id);
        if (!$current || (int)$current['quantity']!==(int)value('original_quantity')) throw new DomainException('Số lượng đã thay đổi. Tải lại và thử lại.');
        db('UPDATE products SET quantity=? WHERE id=? AND is_active=1','ii',(int)$qty,$id);
        $conn->commit();
        flash('Đã lưu số lượng kho.');
    }
    catch(Throwable $e) {
        $conn->rollback();
        flash(error_message($e),'danger');
    }
    redirect('admin-products.php');
}
$state=get_text('state','active');
$keyword=get_text('keyword');
$where=$state==='archived'?'is_active=0':($state==='all'?'1=1':'is_active=1');
$products=rows("SELECT * FROM products WHERE $where AND CONCAT_WS(' ',name,category,brand) LIKE ? ORDER BY id DESC",'s','%'.$keyword.'%');
$adminTitle='Quản lý sản phẩm';
include 'admin-header.php';
?>
<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
    <div>
        <h2 class="fw-bold">Quản lý sản phẩm</h2>
        <p class="text-muted mb-0">Hệ thống quản trị TiniTech</p>
    </div>
    <a href="add-product.php" class="btn btn-success">+ Thêm sản phẩm mới</a>
</div>
<?php show_flash(); ?>
<form method="get" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-6">
            <input class="form-control" name="keyword" placeholder="Tìm tên sản phẩm, loại hoặc hãng" value="<?= h($keyword) ?>">
        </div>
        <div class="col-md-4">
            <select class="form-select" name="state">
                <?php foreach (['active'=>'Đang bán','archived'=>'Đã ẩn','all'=>'Tất cả'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $state===$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </div>
</form>
<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Sản phẩm</th>
                    <th>Phân loại</th>
                    <th>Hãng</th>
                    <th>Giá bán</th>
                    <th>Số lượng kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td>
                        <?php if (!empty($p['image'])): ?>
                        <img src="uploads/<?= rawurlencode(basename($p['image'])) ?>" alt="" width="45" height="45" style="object-fit:contain">
                        <?php endif; ?>
                        <strong><?= h($p['name']) ?></strong>
                    </td>
                    <td><?= h($p['category']) ?></td>
                    <td><?= h($p['brand']) ?></td>
                    <td class="text-danger fw-bold"><?= money($p['price']) ?></td>
                    <td>
                        <?php if ((int)$p['is_active']): ?>
                        <form method="post" class="input-group input-group-sm" style="max-width:170px">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <input type="hidden" name="original_quantity" value="<?= (int)$p['quantity'] ?>">
                            <input type="number" class="form-control" name="quantity" min="0" max="999999999" required value="<?= (int)$p['quantity'] ?>">
                            <button class="btn btn-primary">Lưu</button>
                        </form>
                        <?php else: ?>
                        <?= (int)$p['quantity'] ?>
                        <?php endif; ?>
                    </td>
                    <td><?= (int)$p['is_active']?'<span class="badge bg-success">Đang bán</span>':'<span class="badge bg-secondary">Đã ẩn</span>' ?></td>
                    <td class="text-nowrap">
                        <?php if ((int)$p['is_active']): ?>
                        <a href="edit-product.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form method="post" action="delete-product.php" class="d-inline" onsubmit="return confirm('Xóa hoặc ẩn sản phẩm này?')">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                        <?php else: ?>
                        <form method="post">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button class="btn btn-sm btn-success" name="action" value="restore">Mở lại</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                <tr>
                    <td colspan="8" class="text-center">Không tìm thấy sản phẩm.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'admin-footer.php'; ?>

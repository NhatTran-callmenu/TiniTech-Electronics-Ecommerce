<?php
require 'config.php';
protectAdmin();
require_post();
try {
    $id=(int)value('id');
    $conn->begin_transaction();
    if (!one('SELECT id FROM products WHERE id=? AND is_active=1 FOR UPDATE','i',$id)) throw new DomainException('Không tìm thấy sản phẩm.');
    if (one('SELECT id FROM orders WHERE product_id=? LIMIT 1','i',$id)) {
        db('UPDATE products SET is_active=0 WHERE id=?','i',$id);
        flash('Đã ẩn sản phẩm; giữ dữ liệu lịch sử đơn hàng.');
    }
    else {
        db('DELETE FROM products WHERE id=?','i',$id);
        flash('Đã xóa sản phẩm.');
    }
    $conn->commit();
}
catch(Throwable $e) {
    $conn->rollback();
    flash(error_message($e),'danger');
}
redirect('admin-products.php');

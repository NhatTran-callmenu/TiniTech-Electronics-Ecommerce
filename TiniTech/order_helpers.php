<?php
require_once 'config.php';
function cart_lines(bool $lock=false): array {
    $cart=$_SESSION['cart']??[];
    ksort($cart,SORT_NUMERIC);
    $lines=[];
    foreach ($cart as $id=>$qty) {
        $id=(int)$id;
        $qty=(int)$qty;
        $p=one('SELECT id,name,price,quantity,image FROM products WHERE id=? AND is_active=1'.($lock?' FOR UPDATE':''),'i',$id);
        if (!$p||$qty<1||$qty>(int)$p['quantity']||(int)$p['price']<1) {
            if ($lock) throw new DomainException('Giỏ hàng có sản phẩm đã thay đổi hoặc không đủ tồn kho.');
            if ($p && $qty>0) $lines[]=$p+['buy'=>$qty,'valid'=>false];
            else unset($_SESSION['cart'][$id]);
        }
        else $lines[]=$p+['buy'=>$qty,'valid'=>true];
    }
    return $lines;
}
function shipping_input(): array {
    $name=checked_text('shipping_name',100,'Tên người nhận');
    $phone=checked_text('shipping_phone',20,'Số điện thoại');
    $address=checked_text('shipping_address',500,'Địa chỉ đầy đủ');
    $note=checked_text('shipping_note',500,'Ghi chú',false);
    if (!phone_valid($phone)) throw new DomainException('Số điện thoại cần 9–15 chữ số, có thể bắt đầu bằng +.');
    return [$name,$phone,$address,$note];
}
function create_order(string $method): array {
    global $conn;
    logged_in();
    require_post();
    if (!in_array($method,['QR','VNPAY'],true)) throw new DomainException('Phương thức không hợp lệ.');
    [$name,$phone,$address,$note]=shipping_input();
    $uid=(int)$_SESSION['user_id'];
    $gid='ORD'.bin2hex(random_bytes(12));
    $code=$gid;
    $conn->begin_transaction();
    try {
        // Khóa người mua và sản phẩm để tránh xóa đồng thời / bán quá kho.
        if (!one('SELECT id FROM users WHERE id=? AND is_active=1 FOR UPDATE','i',$uid)) throw new DomainException('Tài khoản không khả dụng.');
        $lines=cart_lines(true);
        if (!$lines) throw new DomainException('Giỏ hàng trống.');
        $total=0;
        foreach ($lines as $p) {
            $qty=$p['buy'];
            $price=(int)$p['price'];
            $pid=(int)$p['id'];
            $sub=$qty*$price;
            $total+=$sub;
            if ($total>999999999999) throw new DomainException('Giá trị đơn hàng vượt giới hạn.');
            db('INSERT INTO orders(user_id,product_id,quantity,total_amount,total_price,transaction_code,status,order_group_id,shipping_name,shipping_phone,shipping_address,shipping_note,payment_method,product_name,stock_reserved) VALUES(?,?,?,?,?,?,\'pending\',?,?,?,?,?,?,?,1)',
            'iiiiissssssss',$uid,$pid,$qty,$price,$sub,$code,$gid,$name,$phone,$address,$note,$method,$p['name']);
            db('UPDATE products SET quantity=quantity-? WHERE id=?','ii',$qty,$pid);
        }
        if ($method==='VNPAY' && ($total<5000 || $total>1000000000)) throw new DomainException('Giá trị đơn không phù hợp giới hạn thanh toán cấu hình. Chọn QR hoặc điều chỉnh giỏ.');
        $conn->commit();
        $_SESSION['cart']=[];
        return [$gid,$total];
    }
    catch(Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}
function order_items(string $gid, ?int $user=null, bool $lock=false): array {
    $sql='SELECT o.*,COALESCE(o.product_name,p.name,CONCAT(\'Sản phẩm #\',o.product_id)) AS display_name FROM orders o LEFT JOIN products p ON p.id=o.product_id WHERE o.order_group_id=?';
    if ($user!==null) {
        $sql.=' AND o.user_id=?';
        return rows($sql.' ORDER BY o.id'.($lock?' FOR UPDATE':''),'si',$gid,$user);
    }
    return rows($sql.' ORDER BY o.id'.($lock?' FOR UPDATE':''),'s',$gid);
}
function order_total(array $items): int {
    $total=0;
    foreach ($items as $i) $total+=(int)$i['total_amount']*(int)$i['quantity'];
    return $total;
}
function update_order(string $gid,string $next): void {
    global $conn;
    $conn->begin_transaction();
    try {
        // Khóa chỉ bảng orders; không khóa outer join.
        $items=rows('SELECT * FROM orders WHERE order_group_id=? ORDER BY product_id,id FOR UPDATE','s',$gid);
        if (!$items) throw new DomainException('Không tìm thấy đơn hàng.');
        $old=$items[0]['status'];
        $method=$items[0]['payment_method'];
        foreach ($items as $i) if ($i['status']!==$old || $i['payment_method']!==$method) throw new DomainException('Đơn cũ có trạng thái không đồng nhất, cần đối chiếu thủ công.');
        if ($next===$old || ($next==='pending' && in_array($old,['AwaitingVerification','Success'],true))) {
            $conn->commit();
            return;
        }
        $allowed=($next==='Paid' && in_array($old,['pending','AwaitingVerification','Success'],true) && $method!=='VNPAY')
        || ($next==='Completed' && $old==='Paid')
        || ($next==='Cancelled' && in_array($old,['pending','AwaitingVerification','Success'],true) && ($method!=='VNPAY' || strtotime($items[0]['created_at']) < time()-900));
        if (!$allowed) throw new DomainException('Không thể chuyển sang trạng thái này. Đơn đã trả tiền không được hủy trực tiếp; VNPAY phải được xác thực, hoặc chờ hết hạn trước khi hủy.');
        if ($next==='Completed') {
            foreach ($items as $i) if (!(int)$i['stock_reserved']) {
                $pid=(int)$i['product_id'];
                $qty=(int)$i['quantity'];
                $p=one('SELECT quantity FROM products WHERE id=? FOR UPDATE','i',$pid);
                if (!$p||$qty<1||(int)$p['quantity']<$qty) throw new DomainException('Đơn cũ không đủ tồn kho.');
                db('UPDATE products SET quantity=quantity-? WHERE id=?','ii',$qty,$pid);
            }
            db('UPDATE orders SET stock_reserved=1 WHERE order_group_id=?','s',$gid);
        }
        if ($next==='Cancelled') {
            foreach ($items as $i) if ((int)$i['stock_reserved']) db('UPDATE products SET quantity=quantity+? WHERE id=?','ii',(int)$i['quantity'],(int)$i['product_id']);
            db('UPDATE orders SET stock_reserved=0 WHERE order_group_id=?','s',$gid);
        }
        db('UPDATE orders SET status=? WHERE order_group_id=?','ss',$next,$gid);
        $conn->commit();
    }
    catch(Throwable $e) {
        $conn->rollback();
        throw $e;
    }
}

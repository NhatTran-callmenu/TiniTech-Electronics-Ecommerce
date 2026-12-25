<?php
require 'order_helpers.php';
require 'vnpay_config.php';
$signature=$_GET['vnp_SecureHash']??'';
$data=[];
foreach ($_GET as $key=>$val) if (str_starts_with($key,'vnp_') && is_string($val) && !in_array($key,['vnp_SecureHash','vnp_SecureHashType'],true)) $data[$key]=$val;
ksort($data);
$expected=hash_hmac('sha512',http_build_query($data,'','&',PHP_QUERY_RFC1738),VNP_HASH_SECRET);
$gid=$data['vnp_TxnRef']??'';
$success=false;
$message=vnp_ready()?'Chữ ký hoặc dữ liệu giao dịch không hợp lệ.':'VNPAY Sandbox chưa được cấu hình.';
if (vnp_ready() && is_string($signature) && hash_equals($expected,$signature) && ($data['vnp_TmnCode']??'')===VNP_TMN_CODE && isset($data['vnp_Amount']) && ctype_digit($data['vnp_Amount'])) {
    try {
        $conn->begin_transaction();
        $items=rows('SELECT * FROM orders WHERE order_group_id=? ORDER BY product_id,id FOR UPDATE','s',$gid);
        if (!$items || $items[0]['payment_method']!=='VNPAY' || (int)$data['vnp_Amount']!==order_total($items)*100) throw new DomainException('Không tìm thấy đơn VNPAY hoặc số tiền không khớp.');
        $old=$items[0]['status'];
        foreach ($items as $i) if ($i['status']!==$old || $i['payment_method']!=='VNPAY') throw new DomainException('Trạng thái đơn không nhất quán.');
        if (($data['vnp_ResponseCode']??'')==='00' && ($data['vnp_TransactionStatus']??'')==='00' && !empty($data['vnp_TransactionNo'])) {
            if ($old==='pending') db("UPDATE orders SET status='Paid',transaction_code=? WHERE order_group_id=?",'ss',$data['vnp_TransactionNo'],$gid);
            if (in_array($old,['pending','Paid','Completed'],true)) {
                $success=true;
                $message='VNPAY đã xác nhận giao dịch.';
            }
            else $message='Đơn đã hủy nhưng cổng trả thành công. Liên hệ cửa hàng để đối soát.';
        }
        else {
            // Không tự giải phóng tồn kho từ một return thất bại; tránh xung đột giao dịch đến muộn.
            $message='Chưa xác nhận thanh toán thành công. Đơn vẫn chờ đối soát từ VNPAY.';
        }
        $conn->commit();
    }
    catch(Throwable $e) {
        $conn->rollback();
        $message=error_message($e);
    }
}
$pageTitle='Kết quả thanh toán';
include 'header.php';
?>
<div class="container py-5" style="max-width:600px">
    <div class="card shadow-sm p-4 text-center">
        <h3 class="<?= $success?'text-success':'text-warning' ?>"><?= $success?'Thanh toán thành công':'Kết quả thanh toán' ?></h3>
        <p><?= h($message) ?></p>
        <a href="my-orders.php" class="btn btn-success">Xem đơn hàng của tôi</a>
        <a href="index.php" class="btn btn-outline-secondary mt-2">Tiếp tục mua sắm</a>
    </div>
</div>
<?php include 'footer.php'; ?>

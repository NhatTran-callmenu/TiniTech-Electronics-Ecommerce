<?php
require 'order_helpers.php';
require 'vnpay_config.php';
logged_in();
require_post();
try {
    if (!vnp_ready()) throw new DomainException('VNPAY Sandbox chưa được cấu hình.');
    [$order_group_id,$total]=create_order('VNPAY');
}
catch(Throwable $e) {
    flash(error_message($e),'danger');
    redirect('cart.php');
}
// 2. Dựng tham số gửi sang VNPay
$vnp_TxnRef = $order_group_id;
// mã tham chiếu đơn hàng (duy nhất)
$vnp_Amount = (int)round($total * 100);
// VNPay tính theo đơn vị x100
$inputData = [
"vnp_Version" => "2.1.0",
"vnp_Command" => "pay",
"vnp_TmnCode" => VNP_TMN_CODE,
"vnp_Amount" => $vnp_Amount,
"vnp_CurrCode" => "VND",
"vnp_TxnRef" => $vnp_TxnRef,
"vnp_OrderInfo" => "Thanh toan don hang " . $vnp_TxnRef,
"vnp_OrderType" => "other",
"vnp_Locale" => "vn",
"vnp_ReturnUrl" => vnp_base_url('vnpay_return.php'),
"vnp_IpAddr" => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
"vnp_CreateDate" => date('YmdHis'),
"vnp_ExpireDate" => date('YmdHis', strtotime('+15 minutes')),
];
// 3. Sắp xếp key và tạo chữ ký HMAC-SHA512
ksort($inputData);
$hashdata = "";
$query = "";
$i = 0;
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    }
    else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}
$vnp_Url = VNP_URL . "?" . $query;
$vnpSecureHash = hash_hmac('sha512', $hashdata, VNP_HASH_SECRET);
$vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
// 4. Chuyển hướng sang cổng thanh toán
header("Location: " . $vnp_Url);
exit;

<?php
require 'order_helpers.php';
require 'payment-settings.php';
logged_in();
require_post();
try {
    if (!qr_ready()) throw new DomainException('Cửa hàng chưa cấu hình tài khoản nhận tiền QR.');
    [$gid,$total]=create_order('QR');
    redirect('qr-payment.php?id='.rawurlencode($gid));
}
catch(Throwable $e) {
    flash(error_message($e),'danger');
    redirect('cart.php');
}

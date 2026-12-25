<?php
// Điền mã ngân hàng, số tài khoản và chủ tài khoản của riêng bạn.
// Để trống để tắt chuyển khoản QR.
define('QR_BANK', '');
define('QR_ACCOUNT', '');
define('QR_NAME', '');

function qr_ready(): bool
{
    return preg_match('/^[A-Za-z0-9]+$/D', QR_BANK) === 1
        && preg_match('/^[0-9]+$/D', QR_ACCOUNT) === 1
        && QR_NAME !== '';
}

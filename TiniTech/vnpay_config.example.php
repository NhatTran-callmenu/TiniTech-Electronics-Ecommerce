<?php
// Điền thông tin VNPAY Sandbox của bạn hoặc sử dụng biến môi trường.
// Có thể thay bằng biến môi trường; không đưa file cấu hình lên repo công khai.
define('VNP_TMN_CODE', getenv('TINI_VNP_TMN_CODE') ?: '');
define('VNP_HASH_SECRET', getenv('TINI_VNP_HASH_SECRET') ?: '');
define('VNP_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');

function vnp_base_url(string $page): string
{
    $configured = getenv('TINI_VNP_BASE_URL');
    if ($configured) {
        return rtrim($configured, '/') . '/' . ltrim($page, '/');
    }

    // XAMPP: tự lấy thư mục hiện hành (kể cả đường dẫn lồng nhiều thư mục).
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^(localhost|127\.0\.0\.1)(:[0-9]{1,5})?$/D', $host)) {
        throw new DomainException('Hãy cấu hình TINI_VNP_BASE_URL cho tên miền đang sử dụng.');
    }
    $scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/TiniTech/TiniTech/vnpay_create.php')), '/');
    return $scheme . '://' . $host . $folder . '/' . ltrim($page, '/');
}

function vnp_ready(): bool
{
    if (VNP_TMN_CODE === '' || VNP_HASH_SECRET === '') {
        return false;
    }
    try {
        vnp_base_url('vnpay_return.php');
        return true;
    } catch (DomainException $e) {
        return false;
    }
}

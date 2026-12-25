<?php
// 1. Khởi tạo Session ngay đầu file
// Điều này bắt buộc phải có để các biến $_SESSION['filter_category']... hoạt động
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// 2. Cấu hình thông số kết nối
// Bạn hãy kiểm tra tên Database "web_ban_hang" có đúng với tên trong phpMyAdmin không nhé
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "web_ban_hang";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// 3. Kết nối database
$conn = mysqli_connect($host, $user, $pass, $db_name);
// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}
// Thiết lập UTF8 để hiển thị tiếng Việt chuẩn (Tên SP, Hãng, Loại...)
mysqli_set_charset($conn, "utf8mb4");
$conn->query("SET time_zone = '+07:00'");
// 4. Các hàm hỗ trợ hệ thống (Helper Functions)
/**
 * Kiểm tra xem người dùng hiện tại có phải là Admin không
 */
function isAdmin()
{
    return (!empty($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}
/**
 * Chặn người dùng thường vào các trang Admin (như add-product.php, edit-product.php)
 */
function protectAdmin()
{
    if (!isAdmin()) {
        // Nếu không phải admin, đá về trang login hoặc trang chủ kèm thông báo
        header("Location: login.php");
        exit();
    }
}
/**
 * Hàm làm sạch dữ liệu đầu vào (Tránh XSS cơ bản)
 */
function cleanInput($data)
{
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return mysqli_real_escape_string($conn, $data);
}
require_once __DIR__.'/tini_helpers.php';
date_default_timezone_set('Asia/Ho_Chi_Minh');
// Kiểm tra lại tài khoản hiện tại trong DB mỗi request: đổi quyền/xóa có hiệu lực.
if (!empty($_SESSION['user_id'])) {
    $current = one('SELECT id,username,role FROM users WHERE id=? AND is_active=1','i',(int)$_SESSION['user_id']);
    if (!$current) {
        unset($_SESSION['user_id'],$_SESSION['username'],$_SESSION['role'],$_SESSION['user_role'],$_SESSION['cart'],$_SESSION['csrf']);
    }
    else {
        $_SESSION['username']=$current['username'];
        $_SESSION['role']=$current['role'];
        $_SESSION['user_role']=$current['role'];
    }
}

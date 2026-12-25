<?php
// Các helper dùng chung cho TiniTech (PHP 8.2, mysqli).
function h($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function db(string $sql, string $types='', ...$params): mysqli_stmt {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($types !== '') $stmt->bind_param($types, ...$params);
    $stmt->execute();
    return $stmt;
}
function rows(string $sql, string $types='', ...$params): array {
    return db($sql,$types,...$params)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function one(string $sql, string $types='', ...$params): ?array {
    return db($sql,$types,...$params)->get_result()->fetch_assoc() ?: null;
}
function redirect(string $url): never {
    header('Location: '.$url);
    exit;
}
function csrf(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): void {
    echo '<input type="hidden" name="csrf" value="'.h(csrf()).'">';
}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['csrf'] ?? null) || !hash_equals(csrf(), $_POST['csrf'])) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang.');
    }
}
function flash(string $message, string $type='success'): void {
    $_SESSION['flash'] = [$message,$type];
}
function show_flash(): void {
    if (isset($_SESSION['flash'])) {
        [$m,$t]=$_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-'.h($t).'">'.h($m).'</div>';
    }
}
function logged_in(): void {
    if (empty($_SESSION['user_id'])) redirect('login.php');
}
function value(string $key): string {
    return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
}
function text_length(string $v): int {
    return function_exists('mb_strlen') ? mb_strlen($v,'UTF-8') : (preg_match_all('/./us',$v) ?: strlen($v));
}
function checked_text(string $key,int $max,string $label,bool $required=true): string {
    $v=value($key);
    if (($required && $v==='') || text_length($v)>$max) throw new DomainException($label.' không hợp lệ.');
    return $v;
}
function phone_valid(string $p): bool {
    return preg_match('/^\+?[0-9]{9,15}$/D',$p)===1;
}
function money($v): string {
    return number_format((float)$v,0,',','.').'đ';
}
function status_label(string $s): string
{
    return [
    'pending' => 'Chờ duyệt',
    'AwaitingVerification' => 'Chờ duyệt',
    'Paid' => 'Đã thanh toán',
    'Completed' => 'Thành công',
    'Cancelled' => 'Thất bại',
    'Success' => 'Chờ duyệt'
    ][$s] ?? 'Chờ duyệt';
}
function status_style(string $s): string
{
    return [
    'Paid' => 'paid',
    'Completed' => 'completed',
    'Cancelled' => 'cancelled'
    ][$s] ?? 'pending';
}
function error_message(Throwable $e): string {
    if ($e instanceof DomainException) return $e->getMessage();
    error_log((string)$e);
    if ($e instanceof mysqli_sql_exception && $e->getCode()===1062) return 'Tên đã tồn tại. Vui lòng dùng tên khác.';
    return 'Không thể lưu dữ liệu. Kiểm tra kết nối và đã chạy script SQL cập nhật.';
}

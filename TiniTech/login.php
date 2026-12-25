<?php
require_once 'config.php';
$error='';
$next=(($_GET['next']??$_POST['next']??'')==='cart')?'cart':'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_post();
    $username=value('user');
    $password=is_string($_POST['pass']??null)?$_POST['pass']:'';
    $account=one('SELECT id,username,password,role,is_active FROM users WHERE username=?','s',$username);
    if (!$account || !password_verify($password,(string)$account['password'])) $error='Tên đăng nhập hoặc mật khẩu không chính xác.';
    elseif ((int)$account['is_active']!==1) $error='Tài khoản đã bị khóa. Vui lòng liên hệ quản trị viên.';
    else {
        session_regenerate_id(true);
        unset($_SESSION['csrf']);
        $_SESSION['user_id']=$account['id'];
        $_SESSION['username']=$account['username'];
        $_SESSION['role']=$_SESSION['user_role']=$account['role'];
        redirect($next==='cart'?'cart.php':($account['role']==='admin'?'admin-index.php':'index.php'));
    }
}
$pageTitle='Đăng nhập';
include 'header.php';
?>
<section class="bg-light py-5">
    <div class="container">
        <div class="card auth-card mx-auto p-4 p-md-5 shadow-sm border-0" style="max-width:480px">
            <a href="<?= $next==='cart'?'cart.php':'index.php' ?>" class="text-success text-decoration-none">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
            <h1 class="h2 mt-4">Đăng nhập</h1>
            <p class="text-muted">Chào mừng bạn đến với TiniTech.</p>
            <?php show_flash(); if ($error): ?>
            <div class="alert alert-danger">
                <?= h($error) ?>
            </div>
            <?php endif; ?>
            <form method="post">
                <?php csrf_field(); ?>
                <input type="hidden" name="next" value="<?= h($next) ?>">
                <label for="user" class="form-label">Tên đăng nhập</label>
                <input id="user" name="user" autocomplete="username" class="form-control mb-3" required maxlength="50" value="<?= h($_POST['user']??'') ?>">
                <label for="pass" class="form-label">Mật khẩu</label>
                <input id="pass" name="pass" autocomplete="current-password" type="password" class="form-control mb-4" required>
                <button class="btn btn-success w-100">Đăng nhập</button>
            </form>
            <p class="text-center mt-4 mb-0">
                Chưa có tài khoản?
                <a class="text-success" href="register_view.php<?= $next?'?next=cart':'' ?>">Đăng ký</a>
            </p>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>

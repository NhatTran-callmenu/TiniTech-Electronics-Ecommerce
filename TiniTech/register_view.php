<?php
require_once 'config.php';
$next=($_GET['next']??'')==='cart'?'cart':'';
$pageTitle='Đăng ký';
include 'header.php';
?>
<section class="bg-light py-5">
    <div class="container">
        <div class="card auth-card mx-auto p-4 p-md-5 shadow-sm border-0" style="max-width:520px">
            <a href="<?= $next==='cart'?'cart.php':'index.php' ?>" class="text-success text-decoration-none">
                <i class="fas fa-arrow-left"></i>
                Quay lại
            </a>
            <h1 class="h2 mt-4">Tạo tài khoản</h1>
            <?php show_flash(); if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                Thông tin không hợp lệ hoặc tên đăng nhập đã tồn tại.
            </div>
            <?php endif; ?>
            <form method="post" action="register_action.php">
                <?php csrf_field(); ?>
                <input type="hidden" name="next" value="<?= h($next) ?>">
                <?php
                foreach (['username'=>['Tên đăng nhập','text',50],'fullname'=>['Họ và tên','text',100],'email'=>['Email','email',100],'phone'=>['Số điện thoại (không bắt buộc)','tel',20],'password'=>['Mật khẩu (ít nhất 8 ký tự)','password',72]] as $key=>$f):
                ?>
                <label class="form-label mt-3" for="<?= $key ?>"><?= h($f[0]) ?></label>
                <input id="<?= $key ?>" type="<?= $f[1] ?>" name="<?= $key ?>" maxlength="<?= $f[2] ?>" class="form-control" <?= $key==='phone'?'':'required' ?> <?= $key==='password'?'minlength="8" autocomplete="new-password"':'' ?>>
                <?php endforeach; ?>
                <button class="btn btn-success w-100 mt-4">Đăng ký</button>
            </form>
            <p class="text-center mt-4 mb-0">
                Đã có tài khoản?
                <a class="text-success" href="login.php<?= $next?'?next=cart':'' ?>">Đăng nhập</a>
            </p>
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>

<?php
require 'config.php';
require_post();
try {
    $u=checked_text('username',50,'Tên đăng nhập');
    $f=checked_text('fullname',100,'Họ tên');
    $e=checked_text('email',100,'Email');
    $p=checked_text('phone',20,'Điện thoại',false);
    $pw=is_string($_POST['password']??null)?$_POST['password']:'';
    if (strlen($pw)<8||strlen($pw)>72||!filter_var($e,FILTER_VALIDATE_EMAIL)||($p!==''&&!phone_valid($p))) throw new DomainException('Thông tin không hợp lệ.');
    if (one('SELECT id FROM users WHERE username=?','s',$u)) throw new DomainException('Tên đăng nhập đã tồn tại.');
    db("INSERT INTO users(username,password,fullname,email,phone,role,is_active) VALUES(?,?,?,?,?,'customer',1)",'sssss',$u,password_hash($pw,PASSWORD_DEFAULT),$f,$e,$p);
    flash('Đăng ký thành công. Vui lòng đăng nhập.');
    redirect('login.php'.(value('next')==='cart'?'?next=cart':''));
}
catch(Throwable $e) {
    error_message($e);
    redirect('register_view.php?error=1'.(value('next')==='cart'?'&next=cart':''));
}

<?php
require_once 'config.php';
protectAdmin();
$adminTitle=$adminTitle??'Quản trị';
$activeAdmin=$activeAdmin??basename($_SERVER['PHP_SELF']);
$adminLinks=[
['admin-index.php','fas fa-tachometer-alt','Bảng điều khiển'],
['admin-products.php','fas fa-boxes','Quản lý sản phẩm'],
['admin-orders.php','fas fa-shopping-cart','Quản lý đơn hàng'],
['admin-stats.php','fas fa-chart-bar','Thống kê đơn hàng'],
['admin-users.php','fas fa-users','Quản lý tài khoản'],
['admin-posts.php','fas fa-newspaper','Quản lý bài viết']
];
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= h($adminTitle) ?> | TiniTech</title>
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/fontawesome.min.css">
        <link rel="stylesheet" href="admin-users.css">
        <link rel="stylesheet" href="assets/css/admin-tinitech.css">
    </head>
    <body class="admin-ui">
        <header class="topbar">
            <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-label="Mở menu">
                <i class="fas fa-bars"></i>
            </button>
            <a href="admin-index.php" class="brand">
                <i class="fas fa-store"></i>
                TiniTech
            </a>
            <div class="breadcrumb mb-0">
                <a href="admin-index.php">Quản trị</a>
                <i class="fas fa-chevron-right"></i>
                <span><?= h($adminTitle) ?></span>
            </div>
            <div class="top-user">
                <a href="index.php" class="btn btn-secondary store-link">
                    <i class="fas fa-external-link-alt"></i>
                    Cửa hàng
                </a>
                <span class="user-icon">
                    <i class="fas fa-user"></i>
                </span>
                <div>
                    <strong><?= h($_SESSION['username']) ?></strong>
                    <small>Quản trị viên</small>
                </div>
            </div>
        </header>
        <aside class="sidebar" id="sidebar">
            <nav aria-label="Menu quản trị">
                <?php foreach ($adminLinks as $link): ?>
                <a href="<?= h($link[0]) ?>" class="nav-item <?= $activeAdmin===$link[0]?'active':'' ?>">
                    <i class="<?= h($link[1]) ?>"></i>
                    <?= h($link[2]) ?>
                </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-footer">
                <form action="logout.php" method="post">
                    <?php csrf_field(); ?>
                    <button type="submit" class="nav-item logout logout-button">
                        <i class="fas fa-sign-out-alt"></i>
                        Đăng xuất
                    </button>
                </form>
            </div>
        </aside>
        <button type="button" id="overlay" class="overlay" aria-label="Đóng menu" hidden></button>
        <main class="main-wrap admin-content">

<?php
require_once __DIR__.'/store_helpers.php';
$pageTitle=$pageTitle??'TiniTech';
$current=basename($_SERVER['PHP_SELF']);
$customerLogged=!empty($_SESSION['user_id']);
$cartCount = store_cart_count();

// Thông tin menu tài khoản lấy từ phiên đăng nhập hiện tại.
$accountName = $customerLogged
    ? (string)($_SESSION['username'] ?? 'Tài khoản')
    : '';
$accountIsAdmin = $customerLogged && isAdmin();
$accountRole = $accountIsAdmin ? 'Quản trị viên' : 'Khách hàng';
$accountInitials = 'TK';

if ($customerLogged && preg_match_all('/[^\s]/u', $accountName, $accountChars)) {
    $accountInitials = implode('', array_slice($accountChars[0], 0, 2));
    $accountInitials = function_exists('mb_strtoupper')
        ? mb_strtoupper($accountInitials, 'UTF-8')
        : strtoupper($accountInitials);
}
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= h($pageTitle) ?> | TiniTech</title>
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/fontawesome.min.css">
        <link rel="stylesheet" href="assets/css/tinitech.css">
        <style>
            /* Giao diện menu tài khoản: chỉ tác động đến header. */
            .store-account {
                position: relative;
                flex-shrink: 0;
            }

            .store-account .account-trigger,
            .account-login {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                border: 1px solid #e0e8f4;
                border-radius: 50px;
                padding: 5px 12px 5px 5px;
                min-height: 46px;
                color: #21314c;
                background: #fff;
                font-weight: 650;
                font-size: 14px;
                transition: background .18s ease, border-color .18s ease;
            }

            .store-account .account-trigger:hover,
            .store-account .account-trigger[aria-expanded="true"],
            .account-login:hover {
                border-color: #aac8fa;
                background: #edf4ff;
                color: #1764ed;
            }

            .store-account .account-trigger:focus-visible,
            .account-login:focus-visible {
                outline: 3px solid #b4d0ff;
                outline-offset: 2px;
            }

            .store-account .account-trigger::after {
                display: none;
            }

            .account-avatar {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: linear-gradient(135deg, #1e7aff, #114abf);
                color: #fff;
                font-size: 12px;
                font-weight: 750;
                letter-spacing: .01em;
                box-shadow: 0 3px 9px #1764ed24;
                line-height: 1;
            }

            .account-trigger-name {
                max-width: 96px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                color: #25334b;
            }

            .account-chevron {
                font-size: 10px;
                color: #607594;
                transition: transform .18s ease;
            }

            .account-trigger[aria-expanded="true"] .account-chevron {
                transform: rotate(180deg);
            }

            .store-account .account-menu {
                width: 294px;
                max-width: calc(100vw - 30px);
                min-width: 0;
                margin-top: 12px;
                border: 1px solid #e3eaf3;
                border-radius: 20px;
                padding: 8px;
                background: #fff;
                box-shadow: 0 18px 48px #142b5330, 0 3px 10px #142b530b;
                overflow: hidden;
                font-size: 14px;
                z-index: 1050;
            }

            .store-account .account-menu.show {
                animation: account-menu-in .16s ease-out;
            }

            @keyframes account-menu-in {
                from {
                    opacity: 0;
                    translate: 0 -5px;
                }

                to {
                    opacity: 1;
                    translate: 0 0;
                }
            }

            .account-menu-profile {
                display: flex;
                align-items: center;
                gap: 11px;
                padding: 14px 12px;
                background: linear-gradient(120deg, #e9f1ff, #f7faff);
                border: 1px solid #dfeaff;
                border-radius: 14px;
                margin-bottom: 7px;
            }

            .account-menu-profile .account-avatar {
                width: 43px;
                height: 43px;
                font-size: 16px;
            }

            .account-profile-info {
                flex: 1;
                min-width: 0;
            }

            .account-profile-name {
                display: block;
                font-size: 16px;
                line-height: 1.35;
                font-weight: 750;
                color: #19273e;
                overflow-wrap: anywhere;
            }

            .account-profile-role {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                color: #41649a;
                font-size: 12px;
                font-weight: 600;
                margin-top: 4px;
            }

            .account-profile-role i {
                font-size: 11px;
                color: #1764ed;
            }

            .store-account .account-menu-label {
                padding: 10px 9px 6px;
                color: #65758c;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .05em;
                text-transform: uppercase;
            }

            .store-account .account-menu-item {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 9px 8px;
                border-radius: 12px;
                min-height: 49px;
                color: #1e2c43;
                font-size: 14px;
                font-weight: 600;
                white-space: normal;
                text-decoration: none;
                transition: background .15s ease, color .15s ease;
            }

            .account-menu-icon {
                width: 35px;
                height: 35px;
                flex: 0 0 35px;
                display: grid;
                place-items: center;
                border-radius: 10px;
                font-size: 15px;
                color: #1764ed;
                background: #edf4ff;
            }

            .account-menu-text {
                display: flex;
                flex-direction: column;
                flex: 1;
                min-width: 0;
                line-height: 1.45;
            }

            .account-menu-text small {
                color: #6b7a91;
                font-size: 11px;
                font-weight: 400;
            }

            .account-menu-arrow {
                color: #9badc7;
                font-size: 10px;
                margin-left: auto;
                flex-shrink: 0;
            }

            .store-account .account-menu-item:hover,
            .store-account .account-menu-item:focus {
                background: #f0f5ff;
                color: #145acb;
            }

            .store-account .account-menu-item:hover .account-menu-icon,
            .store-account .account-menu-item:focus .account-menu-icon {
                background: #dceaff;
            }

            .store-account .account-menu-divider {
                border-top: 1px solid #e7edf5;
                margin: 7px 3px;
            }

            .store-account .account-logout {
                width: 100%;
                border: 0;
                color: #bf3d45;
                background: transparent;
                text-align: left;
            }

            .account-logout .account-menu-icon {
                color: #c43f46;
                background: #fff0f0;
            }

            .store-account .account-logout:hover,
            .store-account .account-logout:focus {
                color: #b02e36;
                background: #fff1f1;
            }

            .store-account .account-logout:hover .account-menu-icon,
            .store-account .account-logout:focus .account-menu-icon {
                background: #ffe0e1;
            }

            .account-login {
                padding: 6px 12px 6px 6px;
                text-decoration: none;
            }

            .account-login .account-avatar {
                background: #edf4ff;
                color: #1764ed;
                box-shadow: none;
                font-size: 15px;
            }

            @media (min-width: 992px) and (max-width: 1199px) {
                .account-trigger-name,
                .account-login-text {
                    display: none;
                }
            }

            @media (max-width: 991px) {
                .store-account,
                .account-login {
                    margin-left: auto;
                }

                .store-account .account-menu {
                    right: 0;
                    left: auto;
                    max-width: calc(100vw - 28px);
                }

                .account-trigger-name {
                    max-width: 110px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .store-account .account-menu.show {
                    animation: none;
                }

                .account-chevron {
                    transition: none;
                }
            }
        </style>
    </head>
    <body>
        <!-- Giao diện dựa trên TemplateMo 559 Zay Shop. -->
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark d-none d-lg-block" id="templatemo_nav_top">
            <div class="container text-light">
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div class="top-contact">
                        <a href="mailto:tinitech@gmail.com">
                            <i class="fa fa-envelope me-2"></i>
                            tinitech@gmail.com
                        </a>
                        <a href="tel:0902169760">
                            <i class="fa fa-phone me-2"></i>
                            0902 169 760
                        </a>
                    </div>
                    <a class="text-light text-decoration-none" href="guarantee.php">Chính sách bảo hành</a>
                </div>
            </div>
        </nav>
        <nav class="navbar navbar-expand-lg navbar-light shadow-sm store-navbar">
            <div class="container">
                <a class="navbar-brand text-success logo" href="index.php">
                    <i class="fas fa-microchip logo-icon"></i>
                    TiniTech
                    <span>.</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#store-nav" aria-label="Mở menu" aria-controls="store-nav" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="store-nav">
                    <ul class="navbar-nav mx-auto store-nav">
                        <li class="nav-item">
                            <a class="nav-link <?= $current==='index.php'?'active':'' ?>" href="index.php">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= in_array($current,['shop.php','detail.php'],true)?'active':'' ?>" href="shop.php">Cửa hàng</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#categories">Danh mục</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#best-sellers">Bán chạy</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= in_array($current,['blog.php','blog-detail.php'],true)?'active':'' ?>" href="blog.php">Tin tức</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $current==='contact.php'?'active':'' ?>" href="contact.php">Liên hệ</a>
                        </li>
                    </ul>
                    <div class="store-nav-actions">
                        <button class="btn icon-button" type="button" data-bs-toggle="modal" data-bs-target="#store-search" aria-label="Tìm kiếm">
                            <i class="fas fa-search"></i>
                        </button>
                        <a class="icon-button cart-icon" href="cart.php" aria-label="Giỏ hàng (<?= $cartCount ?> sản phẩm)">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?= $cartCount ?></span>
                        </a>
                        <?php if ($customerLogged): ?>
                            <div class="dropdown store-account">
                                <button
                                    type="button"
                                    class="account-trigger dropdown-toggle"
                                    id="store-account-trigger"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Menu tài khoản <?= h($accountName) ?>"
                                >
                                    <span class="account-avatar" aria-hidden="true">
                                        <?= h($accountInitials) ?>
                                    </span>

                                    <span class="account-trigger-name">
                                        <?= h($accountName) ?>
                                    </span>

                                    <i class="fas fa-chevron-down account-chevron" aria-hidden="true"></i>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end account-menu" aria-labelledby="store-account-trigger">
                                    <li class="account-menu-profile">
                                        <span class="account-avatar" aria-hidden="true">
                                            <?= h($accountInitials) ?>
                                        </span>

                                        <div class="account-profile-info">
                                            <span class="account-profile-name">
                                                <?= h($accountName) ?>
                                            </span>

                                            <span class="account-profile-role">
                                                <i class="fas <?= $accountIsAdmin ? 'fa-shield-alt' : 'fa-user' ?>" aria-hidden="true"></i>
                                                <?= h($accountRole) ?>
                                            </span>
                                        </div>
                                    </li>

                                    <li class="account-menu-label">
                                        Tài khoản của tôi
                                    </li>

                                    <li>
                                        <a class="dropdown-item account-menu-item" href="my-orders.php">
                                            <span class="account-menu-icon">
                                                <i class="fas fa-shopping-bag" aria-hidden="true"></i>
                                            </span>

                                            <span class="account-menu-text">
                                                Đơn hàng của tôi
                                                <small>Theo dõi lịch sử mua sắm</small>
                                            </span>

                                            <i class="fas fa-chevron-right account-menu-arrow" aria-hidden="true"></i>
                                        </a>
                                    </li>

                                    <?php if ($accountIsAdmin): ?>
                                        <li>
                                            <a class="dropdown-item account-menu-item" href="admin-index.php">
                                                <span class="account-menu-icon">
                                                    <i class="fas fa-cog" aria-hidden="true"></i>
                                                </span>

                                                <span class="account-menu-text">
                                                    Quản trị hệ thống
                                                    <small>Quản lý cửa hàng TiniTech</small>
                                                </span>

                                                <i class="fas fa-chevron-right account-menu-arrow" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <li>
                                        <hr class="dropdown-divider account-menu-divider">
                                    </li>

                                    <li>
                                        <form method="post" action="logout.php">
                                            <?php csrf_field(); ?>

                                            <button type="submit" class="dropdown-item account-menu-item account-logout">
                                                <span class="account-menu-icon">
                                                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                                </span>

                                                <span class="account-menu-text">
                                                    Đăng xuất
                                                </span>

                                                <i class="fas fa-chevron-right account-menu-arrow" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a class="account-login" href="login.php" aria-label="Đăng nhập">
                                <span class="account-avatar" aria-hidden="true">
                                    <i class="fas fa-user"></i>
                                </span>

                                <span class="account-login-text">Đăng nhập</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        <div class="modal fade" id="store-search" tabindex="-1" aria-labelledby="search-title">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="search-title">Tìm kiếm sản phẩm</h5>
                        <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <form method="get" action="shop.php" class="input-group">
                            <input class="form-control" name="keyword" type="search" placeholder="Tên sản phẩm, hãng..." aria-label="Tìm kiếm">
                            <button class="btn btn-success">Tìm kiếm</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <main class="store-main">

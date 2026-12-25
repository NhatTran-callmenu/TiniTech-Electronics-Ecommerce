<?php

require_once 'config.php';
protectAdmin();

$self = (int) $_SESSION['user_id'];

// Xử lý các thao tác thay đổi dữ liệu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_post();

    try {

        $action = value('action');
        $id = (int) value('id');

        $conn->begin_transaction();

        if ($action === 'lock' || $action === 'unlock'
            || $action === 'delete') {

            if ($id === $self) {
                throw new DomainException(
                    'Không thể khóa hoặc xóa chính tài khoản đang đăng nhập.'
                );
            }

            $target = one(
                "SELECT id, is_active
                 FROM users WHERE id = ? FOR UPDATE",
                "i", $id
            );

            if (!$target) {
                throw new DomainException('Tài khoản không tồn tại.');
            }

            if ($action === 'delete') {

                $order = one(
                    "SELECT id FROM orders WHERE user_id = ? LIMIT 1",
                    "i", $id
                );

                if ($order) {
                    throw new DomainException(
                        'Tài khoản đã có đơn hàng. Hãy khóa thay vì xóa.'
                    );
                }

                db("DELETE FROM users WHERE id = ?", "i", $id);
                $message = 'Đã xóa tài khoản.';

            } else {

                $active = $action === 'unlock' ? 1 : 0;

                db(
                    "UPDATE users SET is_active = ? WHERE id = ?",
                    "ii", $active, $id
                );

                $message = $active
                    ? 'Đã mở khóa tài khoản. Người dùng có thể đăng nhập lại.'
                    : 'Đã khóa tài khoản. Có thể bấm Mở khóa trong danh sách.';
            }

        } elseif ($action === 'create' || $action === 'update') {

            $username = checked_text('username', 50, 'Tên đăng nhập');
            $fullname = checked_text('fullname', 100, 'Họ tên');
            $email = checked_text('email', 100, 'Email');
            $phone = checked_text('phone', 20, 'Số điện thoại', false);
            $role = value('role');
            $status = value('is_active');

            if (!in_array($status, array('0', '1'), true)) {
                throw new DomainException('Trạng thái không hợp lệ.');
            }

            $active = (int) $status;

            $password = isset($_POST['password'])
                && is_string($_POST['password'])
                ? $_POST['password'] : '';

            $target = null;

            if ($action === 'update') {

                $target = one(
                    "SELECT id, phone, is_active
                     FROM users WHERE id = ? FOR UPDATE",
                    "i", $id
                );

                if (!$target) {
                    throw new DomainException('Tài khoản không tồn tại.');
                }
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new DomainException('Email không hợp lệ.');
            }

            // Cho phép giữ nguyên số điện thoại cũ chưa chuẩn hóa.
            if ($phone !== '' && !phone_valid($phone)
                && (!$target || $phone !== (string) $target['phone'])) {
                throw new DomainException('Số điện thoại không hợp lệ.');
            }

            if (!in_array($role, array('admin', 'customer'), true)) {
                throw new DomainException('Vai trò không hợp lệ.');
            }

            if ($action === 'update' && $id === $self && ($role !== 'admin' || $active !== 1)) {
                throw new DomainException('Không thể tự hạ quyền hoặc khóa tài khoản đang đăng nhập.');
            }

            $checkId = $action === 'create' ? 0 : $id;

            if (one(
                "SELECT id FROM users WHERE username = ? AND id <> ?",
                "si", $username, $checkId
            )) {
                throw new DomainException('Tên đăng nhập đã tồn tại.');
            }

            if (($action === 'create' || $password !== '')
                && (strlen($password) < 8 || strlen($password) > 72)) {
                throw new DomainException('Mật khẩu phải từ 8 đến 72 byte.');
            }

            if ($action === 'create') {

                db(
                    "INSERT INTO users
                     (username, password, fullname, email, phone, role, is_active)
                     VALUES (?, ?, ?, ?, ?, ?, ?)",
                    "ssssssi",
                    $username,
                    password_hash($password, PASSWORD_DEFAULT),
                    $fullname, $email, $phone, $role, $active
                );

                $message = 'Đã thêm tài khoản.';

            } else {

                db(
                    "UPDATE users
                     SET username = ?, fullname = ?, email = ?, phone = ?, role = ?, is_active = ?
                     WHERE id = ?",
                    "sssssii",
                    $username, $fullname, $email, $phone, $role, $active, $id
                );

                if ($password !== '') {

                    db(
                        "UPDATE users SET password = ? WHERE id = ?",
                        "si",
                        password_hash($password, PASSWORD_DEFAULT),
                        $id
                    );
                }

                $message = 'Đã cập nhật tài khoản.';
            }

        } else {
            throw new DomainException('Thao tác không hợp lệ.');
        }

        $conn->commit();
        flash($message);

    } catch (Throwable $error) {

        $conn->rollback();
        flash(error_message($error), 'danger');
    }

    // Quay lại trang thao tác nếu lưu form thất bại.
    if (isset($error) && ($action === 'create' || $action === 'update')) {
        redirect($action === 'create'
            ? 'admin-users.php?add=1'
            : 'admin-users.php?edit=' . $id);
    }

    redirect('admin-users.php');
}

// Thống kê tất cả tài khoản, không phụ thuộc bộ lọc
$stats = one(
    "SELECT COUNT(*) AS total,
            SUM(is_active = 1) AS active,
            SUM(is_active = 0) AS inactive
     FROM users"
);

// Bộ lọc danh sách
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$roleFilter = isset($_GET['role']) && is_string($_GET['role']) ? $_GET['role'] : '';
$statusFilter = isset($_GET['status']) && is_string($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT id, username, fullname, email, phone, role, is_active
        FROM users WHERE 1 = 1";

$types = '';
$params = array();

if ($q !== '') {
    $sql .= " AND CONCAT_WS(' ', id, username, fullname, email, phone) LIKE ?";
    $types .= 's';
    $params[] = '%' . $q . '%';
}

if (in_array($roleFilter, array('admin', 'customer'), true)) {
    $sql .= " AND role = ?";
    $types .= 's';
    $params[] = $roleFilter;
}

if ($statusFilter === '1' || $statusFilter === '0') {
    $sql .= " AND is_active = ?";
    $types .= 'i';
    $params[] = (int) $statusFilter;
}

$users = rows($sql . ' ORDER BY id DESC', $types, ...$params);

// Xác định trang thêm hoặc sửa; không loại tài khoản bị khóa.
$edit = null;

if (isset($_GET['edit'])) {

    $edit = one(
        "SELECT id, username, fullname, email, phone, role, is_active
         FROM users WHERE id = ?",
        "i", (int) $_GET['edit']
    );

    if (!$edit) {
        flash('Không tìm thấy tài khoản.', 'danger');
        redirect('admin-users.php');
    }
}

$showForm = isset($_GET['add']) || $edit !== null;

$form = $edit ?: array(
    'id' => 0, 'username' => '', 'fullname' => '',
    'email' => '', 'phone' => '', 'role' => 'customer', 'is_active' => 1
);

$links = array(
    array('admin-index.php', 'fas fa-home', 'Bảng điều khiển'),
    array('admin-products.php', 'fas fa-box', 'Quản lý sản phẩm'),
    array('admin-orders.php', 'fas fa-shopping-cart', 'Quản lý đơn hàng'),
    array('admin-stats.php', 'fas fa-chart-bar', 'Thống kê đơn hàng'),
    array('admin-users.php', 'fas fa-users', 'Quản lý tài khoản'),
    array('admin-posts.php', 'fas fa-newspaper', 'Quản lý bài viết')
);

$title = $showForm
    ? ($edit ? 'Cập nhật tài khoản' : 'Thêm tài khoản mới')
    : 'Quản lý tài khoản hệ thống';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?> - TiniTech</title>
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="admin-users.css">
</head>
<body>

<header class="topbar">
    <button type="button" class="menu-toggle" id="menu-toggle"
            aria-label="Mở menu" aria-expanded="false">
        <i class="fas fa-bars"></i>
    </button>

    <a href="admin-index.php" class="brand">
        <i class="fas fa-store"></i> TiniTech
    </a>

    <div class="breadcrumb">
        <a href="admin-index.php">Quản trị</a>
        <i class="fas fa-chevron-right"></i>
        <a href="admin-users.php">Quản lý tài khoản</a>
        <?php if ($showForm): ?>
            <i class="fas fa-chevron-right"></i>
            <span><?= $edit ? 'Cập nhật' : 'Thêm mới' ?></span>
        <?php endif; ?>
    </div>

    <div class="top-user">
        <a href="index.php" class="btn btn-secondary store-link">
            <i class="fas fa-external-link-alt"></i> Cửa hàng
        </a>
        <span class="user-icon"><i class="fas fa-user"></i></span>
        <div><strong><?= h($_SESSION['username']) ?></strong>
            <small>Quản trị viên</small></div>
    </div>
</header>

<aside class="sidebar" id="sidebar">
    <nav aria-label="Menu quản trị">
        <?php foreach ($links as $link): ?>
            <a href="<?= h($link[0]) ?>"
               class="nav-item <?= $link[0] === 'admin-users.php' ? 'active' : '' ?>"
               <?= $link[0] === 'admin-users.php' ? 'aria-current="page"' : '' ?>>
                <i class="<?= h($link[1]) ?>"></i>
                <?= h($link[2]) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <form action="logout.php" method="post"><?php csrf_field(); ?><button type="submit" class="nav-item logout logout-button"><i class="fas fa-sign-out-alt"></i> Đăng xuất</button></form>
    </div>
</aside>

<button type="button" id="overlay" class="overlay" aria-label="Đóng menu" hidden></button>

<main class="main-wrap">
    <div class="page-heading">
        <div>
            <h1><i class="fas fa-users"></i> <?= h($title) ?></h1>
            <p><?= $showForm
                ? 'Cập nhật thông tin, vai trò và trạng thái tài khoản.'
                : 'Tra cứu, cấp tài khoản, cập nhật và quản lý quyền truy cập.' ?></p>
        </div>
        <div class="actions">
            <a href="<?= $showForm ? 'admin-users.php' : 'admin-index.php' ?>"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
            <?php if (!$showForm): ?>
                <a href="?add=1" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm tài khoản mới
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php show_flash(); ?>

    <?php if ($showForm): ?>

        <?php $isSelf = $edit && (int) $form['id'] === $self; ?>

        <section class="table-card form-card">
            <div class="table-card-header">
                <h2><i class="fas fa-id-card"></i> Thông tin tài khoản</h2>
                <?php if ($edit): ?>
                    <span class="status <?= (int) $form['is_active'] === 1 ? 'status-active' : 'status-inactive' ?>">
                        <?= (int) $form['is_active'] === 1 ? 'Hoạt động' : 'Đã khóa' ?>
                    </span>
                <?php endif; ?>
            </div>

            <form method="post">
                <?php csrf_field(); ?>
                <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
                <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">

                <div class="fields">
                    <?php if ($edit): ?>
                        <label>Mã tài khoản
                            <input value="#<?= (int) $form['id'] ?>" readonly>
                        </label>
                    <?php endif; ?>

                    <label>Họ và tên *
                        <input name="fullname" maxlength="100" value="<?= h($form['fullname']) ?>" required>
                    </label>

                    <label>Tên đăng nhập *
                        <input name="username" maxlength="50" value="<?= h($form['username']) ?>" required>
                    </label>

                    <label>Email *
                        <input type="email" name="email" maxlength="100" value="<?= h($form['email']) ?>" required>
                    </label>

                    <label>Số điện thoại
                        <input type="tel" name="phone" maxlength="20" value="<?= h($form['phone']) ?>">
                    </label>

                    <label>Mật khẩu <?= $edit ? '' : '*' ?>
                        <input type="password" name="password" minlength="8" maxlength="72"
                               autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
                        <?php if ($edit): ?><small>Bỏ trống nếu không đổi mật khẩu.</small><?php endif; ?>
                    </label>

                    <label>Vai trò
                        <?php if ($isSelf): ?><input type="hidden" name="role" value="admin"><?php endif; ?>
                        <select name="<?= $isSelf ? 'role_display' : 'role' ?>" <?= $isSelf ? 'disabled' : '' ?>>
                            <option value="customer" <?= $form['role'] === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                            <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                        </select>
                    </label>

                    <label>Trạng thái tài khoản
                        <?php if ($isSelf): ?><input type="hidden" name="is_active" value="1"><?php endif; ?>
                        <select name="<?= $isSelf ? 'status_display' : 'is_active' ?>" <?= $isSelf ? 'disabled' : '' ?> required>
                            <option value="1" <?= (int) $form['is_active'] === 1 ? 'selected' : '' ?>>Hoạt động</option>
                            <option value="0" <?= (int) $form['is_active'] === 0 ? 'selected' : '' ?>>Đã khóa</option>
                        </select>
                        <small>Chọn Hoạt động để mở khóa tài khoản.</small>
                    </label>
                </div>

                <footer class="form-footer actions">
                    <a href="admin-users.php" class="btn btn-secondary">Hủy</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Lưu thay đổi
                    </button>
                </footer>
            </form>
        </section>

    <?php else: ?>

        <form class="table-card filters" method="get" action="admin-users.php">
            <label>Tìm kiếm
                <input type="search" name="q" value="<?= h($q) ?>" placeholder="Tên, email, số điện thoại...">
            </label>
            <label>Vai trò
                <select name="role">
                    <option value="">Tất cả vai trò</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                    <option value="customer" <?= $roleFilter === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                </select>
            </label>
            <label>Trạng thái
                <select name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1" <?= $statusFilter === '1' ? 'selected' : '' ?>>Hoạt động</option>
                    <option value="0" <?= $statusFilter === '0' ? 'selected' : '' ?>>Đã khóa</option>
                </select>
            </label>
            <div class="actions">
                <button class="btn btn-primary"><i class="fas fa-search"></i> Tìm kiếm</button>
                <a href="admin-users.php" class="btn btn-secondary">Xóa lọc</a>
            </div>
        </form>

        <section class="table-card">
            <div class="table-card-header">
                <h2><i class="fas fa-users"></i> Danh sách tài khoản (<?= count($users) ?>)</h2>
                <div class="summary" aria-label="Thống kê tài khoản">
                    <a href="admin-users.php" class="count <?= $statusFilter === '' ? 'selected' : '' ?>">
                        Tất cả <b><?= (int) $stats['total'] ?></b>
                    </a>
                    <a href="?status=1" class="count count-active <?= $statusFilter === '1' ? 'selected' : '' ?>">
                        Hoạt động <b><?= (int) $stats['active'] ?></b>
                    </a>
                    <a href="?status=0" class="count count-inactive <?= $statusFilter === '0' ? 'selected' : '' ?>">
                        Đã khóa <b><?= (int) $stats['inactive'] ?></b>
                    </a>
                </div>
            </div>

            <div class="table-scroll">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Mã TK</th>
                            <th>Họ và tên</th>
                            <th>Tên đăng nhập</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <?php
                            $active = (int) $u['is_active'] === 1;
                            $own = (int) $u['id'] === $self;
                            ?>
                            <tr>
                                <td>#<?= (int) $u['id'] ?></td>
                                <td><?= h($u['fullname'] ?: '—') ?></td>
                                <td>
                                    <?= h($u['username']) ?>
                                    <?php if ($own): ?><small class="current">Bạn đang đăng nhập</small><?php endif; ?>
                                </td>
                                <td><?= h($u['email'] ?: '—') ?></td>
                                <td class="nowrap"><?= h($u['phone'] ?: '—') ?></td>
                                <td>
                                    <span class="role <?= $u['role'] === 'admin' ? 'role-admin' : 'role-customer' ?>">
                                        <?= $u['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status <?= $active ? 'status-active' : 'status-inactive' ?>">
                                        <span class="dot"></span> <?= $active ? 'Hoạt động' : 'Đã khóa' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions row-actions">
                                        <a href="?edit=<?= (int) $u['id'] ?>" class="btn btn-secondary btn-sm">
                                            <i class="fas fa-edit"></i> Cập nhật
                                        </a>

                                        <?php if (!$own): ?>

                                            <!-- Tài khoản hoạt động: khóa; tài khoản đã khóa: mở khóa -->
                                            <form method="post" action="admin-users.php"
                                                  onsubmit="return confirm('<?= $active ? 'Khóa tài khoản này?' : 'Mở khóa và cho phép đăng nhập lại?' ?>');">
                                                <?php csrf_field(); ?>
                                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="action" value="<?= $active ? 'lock' : 'unlock' ?>">
                                                <button class="btn btn-sm <?= $active ? 'btn-lock' : 'btn-unlock' ?>">
                                                    <i class="fas <?= $active ? 'fa-lock' : 'fa-lock-open' ?>"></i>
                                                    <?= $active ? 'Khóa' : 'Mở khóa' ?>
                                                </button>
                                            </form>

                                            <form method="post" action="admin-users.php" onsubmit="return confirm('Xóa tài khoản chưa phát sinh đơn hàng?');">
                                                <?php csrf_field(); ?>
                                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button class="btn btn-secondary btn-sm delete-btn" title="Xóa tài khoản" aria-label="Xóa tài khoản">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$users): ?>
                            <tr><td colspan="8" class="empty">Không tìm thấy tài khoản phù hợp.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <footer class="table-footer">
                Hiển thị <?= count($users) ?>/<?= (int) $stats['total'] ?> tài khoản
            </footer>
        </section>

    <?php endif; ?>
</main>

<script>
    const toggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function setMenu(open) {
        sidebar.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
        overlay.hidden = !open;
    }

    toggle.addEventListener('click', function () {
        setMenu(!sidebar.classList.contains('open'));
    });

    overlay.addEventListener('click', function () {
        setMenu(false);
    });
</script>

</body>
</html>

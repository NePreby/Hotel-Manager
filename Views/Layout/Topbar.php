<?php
use Core\Config;
use Core\Session;

$baseUrl = Config::getBaseUrl();
$user = Session::user();
?>
<header class="admin-topbar">
    <div class="topbar-title">
        <?= htmlspecialchars($pageTitle ?? 'Bảng điều khiển Quản trị') ?>
    </div>

    <div class="topbar-user">
        <span class="user-badge"><?= htmlspecialchars($user['full_name'] ?? 'Quản trị viên') ?> (<?= htmlspecialchars($user['role'] ?? 'Admin') ?>)</span>
        <a href="<?= $baseUrl ?>auth/logout" class="btn-admin btn-admin-outline">Đăng Xuất</a>
    </div>
</header>

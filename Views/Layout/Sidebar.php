<?php
use Core\Config;
use Core\Session;

$baseUrl = Config::getBaseUrl();
$user = Session::user();
$currentUrl = $_GET['url'] ?? 'dashboard';
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="<?= $baseUrl ?>dashboard" class="sidebar-brand">
            Aura<span>Stay</span> PMS
        </a>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-item <?= ($currentUrl === 'dashboard') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>dashboard">Tổng quan (Dashboard)</a>
        </li>
        <li class="menu-item <?= str_starts_with($currentUrl, 'adminRoom') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>adminRoom">Sơ đồ Buồng phòng</a>
        </li>
        <li class="menu-item <?= str_starts_with($currentUrl, 'adminBooking') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>adminBooking">Quản lý Đặt phòng</a>
        </li>
        <?php if ($user && $user['role'] === 'admin'): ?>
            <li class="menu-item <?= str_starts_with($currentUrl, 'adminUser') ? 'active' : '' ?>">
                <a href="<?= $baseUrl ?>adminUser">Tài khoản &amp; Phân quyền</a>
            </li>
        <?php endif; ?>
        <li class="menu-item <?= str_starts_with($currentUrl, 'adminReview') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>adminReview">Kiểm duyệt Đánh giá</a>
        </li>
        <li class="menu-item <?= str_starts_with($currentUrl, 'adminReport') ? 'active' : '' ?>">
            <a href="<?= $baseUrl ?>adminReport">Báo cáo Doanh thu</a>
        </li>
        <li class="menu-item" style="margin-top: 24px;">
            <a href="<?= $baseUrl ?>home" target="_blank">Xem Website Khách &rarr;</a>
        </li>
        <li class="menu-item">
            <a href="<?= $baseUrl ?>auth/logout" style="color: #EF4444;">Đăng Xuất</a>
        </li>
    </ul>

    <div class="sidebar-footer">
        Đăng nhập với vai trò: <strong><?= htmlspecialchars(strtoupper($user['role'] ?? 'STAFF')) ?></strong>
    </div>
</aside>

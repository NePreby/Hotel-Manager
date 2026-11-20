<?php
use Core\Config;
use Core\Session;

$baseUrl = Config::getBaseUrl();
$user = Session::user();
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="<?= $baseUrl ?>dashboard" class="sidebar-brand">
            Hotel <span>Manager</span> PMS
        </a>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-item"><a href="<?= $baseUrl ?>dashboard">Tổng quan (Dashboard)</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminRoomType">Quản lý Hạng phòng &amp; Ảnh</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminRoom">Quản lý Phòng (Thêm / Sửa / Xóa)</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminHousekeeping">Quản lý Buồng phòng (Trạng thái)</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminBooking">Quản lý Đặt phòng</a></li>
        <?php if ($user && $user['role'] === 'admin'): ?>
            <li class="menu-item"><a href="<?= $baseUrl ?>adminUser">Tài khoản &amp; Phân quyền</a></li>
        <?php endif; ?>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminReview">Kiểm duyệt Đánh giá</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminReport">Báo cáo Doanh thu</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>adminHotel">Cấu hình Khách sạn</a></li>
        <li class="menu-item" style="margin-top: 24px;"><a href="<?= $baseUrl ?>home" target="_blank">Xem Website Khách</a></li>
        <li class="menu-item"><a href="<?= $baseUrl ?>auth/logout">Đăng Xuất</a></li>
    </ul>

    <div class="sidebar-footer">
        Đăng nhập với vai trò: <strong><?= htmlspecialchars(strtoupper($user['role'] ?? 'STAFF')) ?></strong>
    </div>
</aside>

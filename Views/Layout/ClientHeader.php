<?php
use Core\Config;
use Core\Session;
use Core\Helper;

$currentUser = Session::user();
$baseUrl = Config::getBaseUrl();
$currentUrl = $_GET['url'] ?? '';
$flashSuccess = Session::getFlash('success');
$flashError = Session::getFlash('error');
$flashInfo = Session::getFlash('info');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? Config::APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/client.css">
</head>
<body>
    <header class="client-header">
        <div class="container navbar-inner">
            <a href="<?= $baseUrl ?>home" class="brand-logo">
                <span class="brand-name">Aura<span>Stay</span></span>
                <span class="brand-tagline">Hotels &amp; Resorts</span>
            </a>

            <nav>
                <ul class="nav-links">
                    <li>
                        <a href="<?= $baseUrl ?>home" class="nav-link <?= (empty($currentUrl) || $currentUrl === 'home') ? 'active' : '' ?>">
                            Trang Chủ
                        </a>
                    </li>
                    <li>
                        <a href="<?= $baseUrl ?>room" class="nav-link <?= str_starts_with($currentUrl, 'room') ? 'active' : '' ?>">
                            Hạng Phòng &amp; Biệt Thự
                        </a>
                    </li>
                    <li>
                        <a href="<?= $baseUrl ?>home#hotels-section" class="nav-link">
                            20 Điểm Đến &amp; Khách Sạn
                        </a>
                    </li>
                    <?php if ($currentUser): ?>
                        <li>
                            <a href="<?= $baseUrl ?>profile" class="nav-link <?= str_starts_with($currentUrl, 'profile') ? 'active' : '' ?>">
                                Chuyến Đi Của Tôi
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <div class="nav-actions">
                <?php if ($currentUser): ?>
                    <a href="<?= $baseUrl ?>profile" class="btn btn-outline btn-sm">
                        <?= htmlspecialchars($currentUser['full_name']) ?>
                    </a>
                    <?php if ($currentUser['role'] === 'admin' || $currentUser['role'] === 'staff'): ?>
                        <a href="<?= $baseUrl ?>dashboard" class="btn btn-primary btn-sm">Quản Trị</a>
                    <?php endif; ?>
                    <a href="<?= $baseUrl ?>auth/logout" class="btn btn-outline btn-sm">Đăng Xuất</a>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>auth/login" class="btn btn-outline btn-sm">Đăng Nhập</a>
                    <a href="<?= $baseUrl ?>auth/register" class="btn btn-gold btn-sm">Gia Nhập Hội Viên</a>
                <?php endif; ?>

                <!-- NÚT MENU TRÊN MOBILE -->
                <button type="button" id="mobile_menu_open" class="mobile-menu-btn" aria-label="Mở Menu">
                    Menu &#9776;
                </button>
            </div>
        </div>
    </header>

    <!-- MOBILE DRAWER MENU -->
    <div class="mobile-drawer-backdrop" id="drawer_backdrop"></div>
    <div class="mobile-drawer" id="mobile_drawer">
        <div class="drawer-header">
            <span class="brand-name" style="font-size: 20px;">Aura<span>Stay</span></span>
            <button type="button" id="mobile_menu_close" class="drawer-close" aria-label="Đóng Menu">&times;</button>
        </div>
        <ul class="drawer-nav-list">
            <li><a href="<?= $baseUrl ?>home" class="<?= (empty($currentUrl) || $currentUrl === 'home') ? 'active' : '' ?>">Trang Chủ</a></li>
            <li><a href="<?= $baseUrl ?>room" class="<?= str_starts_with($currentUrl, 'room') ? 'active' : '' ?>">Hạng Phòng &amp; Biệt Thự</a></li>
            <li><a href="<?= $baseUrl ?>home#hotels-section">20 Điểm Đến Toàn Quốc</a></li>
            <?php if ($currentUser): ?>
                <li><a href="<?= $baseUrl ?>profile" class="<?= str_starts_with($currentUrl, 'profile') ? 'active' : '' ?>">Hồ Sơ &amp; Lịch Sử Đặt Phòng</a></li>
                <?php if ($currentUser['role'] === 'admin' || $currentUser['role'] === 'staff'): ?>
                    <li><a href="<?= $baseUrl ?>dashboard" style="color: var(--secondary);">Trang Quản Trị (Admin PMS)</a></li>
                <?php endif; ?>
                <li><a href="<?= $baseUrl ?>auth/logout">Đăng Xuất</a></li>
            <?php else: ?>
                <li><a href="<?= $baseUrl ?>auth/login">Đăng Nhập</a></li>
                <li><a href="<?= $baseUrl ?>auth/register" style="color: var(--secondary);">Đăng Ký Thành Viên</a></li>
            <?php endif; ?>
        </ul>
        <div style="margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border); font-size: 12px; color: var(--text-muted);">
            Hotline Đặt Phòng VIP: <strong>1900 8888</strong>
        </div>
    </div>

    <!-- FLASH MESSAGES (CHỈ RENDER KHI CÓ THÔNG BÁO) -->
    <?php if ($flashSuccess || $flashError || $flashInfo): ?>
        <div class="container" style="margin-top: 24px; margin-bottom: -16px;">
            <?php if ($flashSuccess): ?>
                <div class="flash-message flash-success"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="flash-message flash-error"><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>
            <?php if ($flashInfo): ?>
                <div class="flash-message flash-info"><?= htmlspecialchars($flashInfo) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

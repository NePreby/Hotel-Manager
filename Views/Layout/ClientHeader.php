<?php
use Core\Config;
use Core\Session;
use Core\Helper;

$currentUser = Session::user();
$baseUrl = Config::getBaseUrl();
$currentRoute = trim($_GET['url'] ?? '', '/');
$currentSegment = explode('/', $currentRoute)[0] ?: 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? Config::APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600;1,700&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>Public/css/client.css">
</head>
<body>
    <!-- TOAST NOTIFICATION CONTAINER -->
    <div id="toast-container" class="toast-container"></div>
    <?php if ($msg = Session::getFlash('success')): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { if (window.showToast) window.showToast('success', 'Thành công', <?= json_encode($msg) ?>); });</script>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('error')): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { if (window.showToast) window.showToast('error', 'Lỗi', <?= json_encode($msg) ?>); });</script>
    <?php endif; ?>
    <?php if ($msg = Session::getFlash('info')): ?>
        <script>document.addEventListener('DOMContentLoaded', () => { if (window.showToast) window.showToast('info', 'Thông báo', <?= json_encode($msg) ?>); });</script>
    <?php endif; ?>

    <header class="client-header">
        <div class="container navbar-inner">
            <a href="<?= $baseUrl ?>home" class="brand-logo">
                <span class="brand-name">Hotel <span>Manager</span></span>
                <span class="brand-tagline">Luxury Hotel &amp; Resort</span>
            </a>

            <nav>
                <ul class="nav-links">
                    <li><a href="<?= $baseUrl ?>home" class="nav-link <?= $currentSegment === 'home' ? 'active' : '' ?>">Trang Chủ</a></li>
                    <li><a href="<?= $baseUrl ?>room" class="nav-link <?= $currentSegment === 'room' ? 'active' : '' ?>">Hạng Phòng &amp; Biệt Thự</a></li>
                    <li><a href="<?= $baseUrl ?>service" class="nav-link <?= $currentSegment === 'service' ? 'active' : '' ?>">Dịch Vụ &amp; Tiện Ích</a></li>
                    <li><a href="<?= $baseUrl ?>about" class="nav-link <?= $currentSegment === 'about' ? 'active' : '' ?>">Về Hotel Manager</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <?php if ($currentUser): ?>
                    <a href="<?= $baseUrl ?>profile" class="btn btn-outline btn-sm">
                        <?= htmlspecialchars($currentUser['full_name']) ?>
                    </a>
                    <?php if ($currentUser['role'] === 'admin' || $currentUser['role'] === 'staff'): ?>
                        <a href="<?= $baseUrl ?>dashboard" class="btn btn-primary btn-sm">Quản Trị PMS</a>
                    <?php endif; ?>
                    <a href="<?= $baseUrl ?>auth/logout" class="btn btn-outline btn-sm">Đăng Xuất</a>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>auth/login" class="btn btn-outline btn-sm">Đăng Nhập</a>
                    <a href="<?= $baseUrl ?>auth/register" class="btn btn-gold btn-sm">Gia Nhập Hội Viên</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- FLASH MESSAGES COMPATIBILITY CONTAINER (IF TOAST DISABLED) -->
    <noscript>
        <div class="container" style="margin-top: 20px;">
            <?php if ($msg = Session::getFlash('success')): ?>
                <div class="flash-message flash-success"><?= htmlspecialchars($msg) ?></div>
            <?php endif; ?>
        </div>
    </noscript>

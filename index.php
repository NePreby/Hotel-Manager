<?php
// ==============================================================
// ENTRY POINT: ĐIỂM KHỞI CHẠY HỆ THỐNG QUẢN LÝ KHÁCH SẠN AURASTAY
// ==============================================================

// Bật hiển thị lỗi khi đang ở môi trường phát triển
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Thiết lập múi giờ chuẩn Việt Nam
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Autoload tự động các lớp trong Core, Controllers, Model
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Khởi động phiên làm việc Session
\Core\Session::start();

// Khởi chạy bộ định tuyến MVC
$app = new \Core\App();

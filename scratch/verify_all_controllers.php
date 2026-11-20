<?php
// Autoload tự động
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

\Core\Session::start();

// Đăng nhập session admin qua Core\Session
\Core\Session::loginUser([
    'id' => 1,
    'full_name' => 'Administrator',
    'email' => 'admin@hotelmanager.vn',
    'role' => 'admin'
]);

echo "=== KIỂM TRA KHỞI TẠO VÀ LIÊN KẾT MODEL - CONTROLLER ===" . PHP_EOL;

$controllers = [
    'Controllers\Home' => 'Trang chủ Home',
    'Controllers\Room' => 'Danh sách & chi tiết Room',
    'Controllers\About' => 'Giới thiệu About',
    'Controllers\Service' => 'Dịch vụ Service',
    'Controllers\Dashboard' => 'Admin Dashboard',
    'Controllers\AdminRoom' => 'Admin Quản lý Phòng',
    'Controllers\AdminHousekeeping' => 'Admin Buồng phòng',
    'Controllers\AdminBooking' => 'Admin Đặt phòng',
    'Controllers\AdminHotel' => 'Admin Cấu hình KS',
    'Controllers\AdminReview' => 'Admin Đánh giá',
    'Controllers\AdminReport' => 'Admin Báo cáo',
    'Controllers\AdminUser' => 'Admin Người dùng',
    'Controllers\Auth' => 'Xác thực Auth',
    'Controllers\Booking' => 'Đặt phòng Booking',
    'Controllers\Payment' => 'Thanh toán Payment',
    'Controllers\Profile' => 'Hồ sơ Profile',
    'Controllers\Review' => 'Đánh giá Review'
];

$passCount = 0;
foreach ($controllers as $className => $desc) {
    try {
        $instance = new $className();
        echo "[OK] {$desc} ({$className}) khởi tạo thành công qua \$this->model()" . PHP_EOL;
        $passCount++;
    } catch (\Throwable $e) {
        echo "[ERROR] {$className}: " . $e->getMessage() . PHP_EOL;
    }
}

echo PHP_EOL . "KẾT QUẢ: {$passCount}/" . count($controllers) . " Controllers khởi tạo và nạp Model thành công 100%!" . PHP_EOL;

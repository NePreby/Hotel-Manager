<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Core\DB;

echo "=== MIGRATION: CẤU HÌNH GIÁ THEO GIỜ, CẢ NGÀY, QUA ĐÊM & TÊN PHÒNG ===" . PHP_EOL;

// 1. Thêm các cột vào bảng `rooms` nếu chưa có
$columns = DB::fetchAll("SHOW COLUMNS FROM rooms");
$colNames = array_column($columns, 'Field');

if (!in_array('name', $colNames)) {
    DB::execute("ALTER TABLE rooms ADD COLUMN name VARCHAR(150) NULL AFTER room_type_id");
    echo "[OK] Added column `name` to `rooms`" . PHP_EOL;
}
if (!in_array('price_per_hour', $colNames)) {
    DB::execute("ALTER TABLE rooms ADD COLUMN price_per_hour DECIMAL(12,2) NOT NULL DEFAULT 100000.00 AFTER price");
    echo "[OK] Added column `price_per_hour` to `rooms`" . PHP_EOL;
}
if (!in_array('price_per_day', $colNames)) {
    DB::execute("ALTER TABLE rooms ADD COLUMN price_per_day DECIMAL(12,2) NOT NULL DEFAULT 1000000.00 AFTER price_per_hour");
    echo "[OK] Added column `price_per_day` to `rooms`" . PHP_EOL;
}
if (!in_array('price_overnight', $colNames)) {
    DB::execute("ALTER TABLE rooms ADD COLUMN price_overnight DECIMAL(12,2) NOT NULL DEFAULT 600000.00 AFTER price_per_day");
    echo "[OK] Added column `price_overnight` to `rooms`" . PHP_EOL;
}

// 2. Thêm các cột vào `bookings` và `booking_details` để lưu hình thức đặt phòng
$bColumns = DB::fetchAll("SHOW COLUMNS FROM bookings");
$bColNames = array_column($bColumns, 'Field');

if (!in_array('booking_type', $bColNames)) {
    DB::execute("ALTER TABLE bookings ADD COLUMN booking_type ENUM('hourly', 'overnight', 'daily') NOT NULL DEFAULT 'daily' AFTER payment_method");
    echo "[OK] Added column `booking_type` to `bookings`" . PHP_EOL;
}
if (!in_array('rental_hours', $bColNames)) {
    DB::execute("ALTER TABLE bookings ADD COLUMN rental_hours INT NULL DEFAULT NULL AFTER booking_type");
    echo "[OK] Added column `rental_hours` to `bookings`" . PHP_EOL;
}
if (!in_array('check_in_time', $bColNames)) {
    DB::execute("ALTER TABLE bookings ADD COLUMN check_in_time VARCHAR(10) NULL DEFAULT NULL AFTER rental_hours");
    echo "[OK] Added column `check_in_time` to `bookings`" . PHP_EOL;
}
if (!in_array('check_out_time', $bColNames)) {
    DB::execute("ALTER TABLE bookings ADD COLUMN check_out_time VARCHAR(10) NULL DEFAULT NULL AFTER check_in_time");
    echo "[OK] Added column `check_out_time` to `bookings`" . PHP_EOL;
}

$bdColumns = DB::fetchAll("SHOW COLUMNS FROM booking_details");
$bdColNames = array_column($bdColumns, 'Field');

if (!in_array('booking_type', $bdColNames)) {
    DB::execute("ALTER TABLE booking_details ADD COLUMN booking_type ENUM('hourly', 'overnight', 'daily') NOT NULL DEFAULT 'daily' AFTER nights");
    echo "[OK] Added column `booking_type` to `booking_details`" . PHP_EOL;
}
if (!in_array('rental_hours', $bdColNames)) {
    DB::execute("ALTER TABLE booking_details ADD COLUMN rental_hours INT NULL DEFAULT NULL AFTER booking_type");
    echo "[OK] Added column `rental_hours` to `booking_details`" . PHP_EOL;
}

// 3. Khởi tạo dữ liệu mẫu cho 20 phòng hiện có
// Standard: giờ 100k, đêm 650k, ngày 1.200k
DB::execute("UPDATE rooms SET 
    name = CONCAT('Phòng Tiêu Chuẩn ', room_number),
    price_per_hour = 100000.00,
    price_overnight = 650000.00,
    price_per_day = 1200000.00
    WHERE room_type_id = 2");

// VIP: giờ 200k, đêm 1.400k, ngày 2.500k
DB::execute("UPDATE rooms SET 
    name = CONCAT('Phòng Thượng Hạng ', room_number),
    price_per_hour = 200000.00,
    price_overnight = 1400000.00,
    price_per_day = 2500000.00
    WHERE room_type_id = 1");

echo "=== DI CHUYỂN DỮ LIỆU THÀNH CÔNG ===" . PHP_EOL;

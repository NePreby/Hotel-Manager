<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';

$pdo = Core\DB::getConnection();
if (!$pdo) {
    die("Database connection failed.\n");
}

echo "=== CLEANING UP DATABASE ===\n";

// 1. Tắt tạm thời FOREIGN_KEY_CHECKS để dọn dẹp các bản ghi rác
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

// 2. Xóa toàn bộ các khách sạn thừa (ID > 1), chỉ giữ lại duy nhất 1 khách sạn Hotel Manager (ID = 1)
$delHotels = $pdo->exec("DELETE FROM hotels WHERE id > 1");
echo "Deleted {$delHotels} legacy hotels. Kept only Hotel Manager (ID 1).\n";

// Cập nhật thông tin chuẩn cho Hotel Manager (ID 1)
$pdo->exec("UPDATE hotels SET 
    name = 'Hotel Manager',
    address = 'Võ Nguyên Giáp, Phường Khuê Mỹ, Quận Ngũ Hành Sơn',
    city = 'Đà Nẵng',
    phone = '1800 8899',
    email = 'concierge@hotelmanager.com',
    star_rating = 5,
    description = 'Khách sạn nghỉ dưỡng 5 sao quốc tế Hotel Manager tọa lạc bên bờ biển Mỹ Khê - Non Nước, cung cấp dịch vụ buồng phòng cao cấp VIP và Standard.',
    status = 'active'
    WHERE id = 1");

// 3. Chuẩn hóa room_types: Đảm bảo chỉ có ID 1 (VIP) và ID 2 (Standard)
$delRoomTypes = $pdo->exec("DELETE FROM room_types WHERE id NOT IN (1, 2)");
echo "Deleted {$delRoomTypes} obsolete room types.\n";

$pdo->exec("UPDATE room_types SET 
    hotel_id = 1,
    name = 'VIP',
    base_price = 2500000.00,
    bed_type = '1 King Bed Cỡ Lớn',
    size_m2 = 65,
    view_direction = 'Ocean View (Hướng Biển)',
    status = 'active'
    WHERE id = 1");

$pdo->exec("UPDATE room_types SET 
    hotel_id = 1,
    name = 'Standard',
    base_price = 1200000.00,
    bed_type = '1 Queen Bed / 2 Twin Beds',
    size_m2 = 38,
    view_direction = 'Garden View (Hướng Vườn)',
    status = 'active'
    WHERE id = 2");

// 4. Chuẩn hóa liên kết trong booking_details
$pdo->exec("UPDATE booking_details SET room_type_id = 1 WHERE room_type_id NOT IN (1, 2)");
// Gán room_id hợp lệ cho booking_details (IDs 31..50)
$pdo->exec("UPDATE booking_details SET room_id = 31 WHERE id = 1");
$pdo->exec("UPDATE booking_details SET room_id = 32 WHERE id = 2");
$pdo->exec("UPDATE booking_details SET room_id = NULL WHERE id = 3");
$pdo->exec("UPDATE booking_details SET room_id = 45 WHERE id = 4");
$pdo->exec("UPDATE booking_details SET room_id = 46 WHERE id = 5");

// 5. Chuẩn hóa reviews
$pdo->exec("UPDATE reviews SET 
    room_type_id = 1,
    title = 'Kỳ nghỉ 5 sao hoàn hảo tại Hotel Manager',
    comment = 'Dịch vụ quản gia riêng tuyệt vời, bãi biển cát trắng mịn và hải sản cực kỳ tươi ngon. Phòng nghỉ view biển tuyệt đẹp.'
    WHERE id = 1");

$pdo->exec("UPDATE reviews SET 
    room_type_id = 2,
    title = 'Phòng Standard rất tiện nghi và thoáng mát',
    comment = 'Không gian nghỉ dưỡng yên tĩnh, hồ bơi vô cực rộng rãi và nhân viên phục vụ tận tình chu đáo.'
    WHERE id = 2");

// 6. Xóa các bản ghi room_type_amenities và room_images không thuộc room_type 1 và 2
$pdo->exec("DELETE FROM room_type_amenities WHERE room_type_id NOT IN (1, 2)");
$pdo->exec("DELETE FROM room_images WHERE room_type_id NOT IN (1, 2)");

// Bật lại FOREIGN_KEY_CHECKS
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "=== DATABASE CLEANUP COMPLETED SUCCESSFULLY ===\n";

// Thống kê lại
$tables = ['hotels', 'room_types', 'rooms', 'bookings', 'booking_details', 'reviews', 'users'];
foreach ($tables as $t) {
    $c = $pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    echo "- {$t}: {$c} rows\n";
}

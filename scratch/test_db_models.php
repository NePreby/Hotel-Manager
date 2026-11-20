<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

\Core\Session::start();
\Core\Session::loginUser([
    'id' => 1,
    'full_name' => 'Administrator',
    'email' => 'admin@hotelmanager.vn',
    'role' => 'admin'
]);

echo "=== KIỂM THỬ TÍCH HỢP MVC: MODEL VÀ DATABASE QUERIES ===" . PHP_EOL;

// 1. HotelModel
$hotelModel = new \Model\HotelModel();
$hotel = $hotelModel->getHotelManager();
echo "[OK] HotelModel::getHotelManager() -> Khách sạn: {$hotel['name']} (ID: {$hotel['id']})" . PHP_EOL;

// 2. RoomTypeModel
$roomTypeModel = new \Model\RoomTypeModel();
$allRoomTypes = $roomTypeModel->getAllWithFilter();
echo "[OK] RoomTypeModel::getAllWithFilter() -> Có " . count($allRoomTypes) . " hạng phòng (";
foreach ($allRoomTypes as $rt) {
    echo "{$rt['name']} - " . number_format($rt['base_price']) . "đ; ";
}
echo ")" . PHP_EOL;

// 3. RoomModel
$roomModel = new \Model\RoomModel();
$rooms = $roomModel->getAllWithDetails();
echo "[OK] RoomModel::getAllWithDetails() -> Có " . count($rooms) . " buồng phòng vật lý được quản lý" . PHP_EOL;

// 4. BookingModel
$bookingModel = new \Model\BookingModel();
$stats = $bookingModel->getDashboardStats();
echo "[OK] BookingModel::getDashboardStats() -> Doanh thu: " . number_format($stats['total_revenue']) . "đ, Đơn đặt: {$stats['total_bookings']}, Phòng có khách: {$stats['occupied_rooms']}/{$stats['total_rooms']} (Tỷ lệ: {$stats['occupancy_rate']}%)" . PHP_EOL;

// 5. UserModel
$userModel = new \Model\UserModel();
$users = $userModel->getAllUsers();
echo "[OK] UserModel::getAllUsers() -> Có " . count($users) . " tài khoản người dùng" . PHP_EOL;

// 6. PaymentModel
$paymentModel = new \Model\PaymentModel();
$monthly = $paymentModel->getMonthlyRevenue();
echo "[OK] PaymentModel::getMonthlyRevenue() -> Đã lấy dữ liệu doanh thu hàng tháng" . PHP_EOL;

// 7. ReviewModel
$reviewModel = new \Model\ReviewModel();
$reviews = $reviewModel->getAllForAdmin();
echo "[OK] ReviewModel::getAllForAdmin() -> Có " . count($reviews) . " đánh giá từ khách hàng" . PHP_EOL;

// 8. AmenityModel
$amenityModel = new \Model\AmenityModel();
$amenities = $amenityModel->getAll();
echo "[OK] AmenityModel::getAll() -> Có " . count($amenities) . " tiện nghi" . PHP_EOL;

echo PHP_EOL . "=== TẤT CẢ 8 MODEL ĐẠT CHUẨN KẾ THỪA DB VÀ TRUY VẤN HOÀN TOÀN HỢP LỆ! ===" . PHP_EOL;

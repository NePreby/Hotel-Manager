<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Model\RoomModel;
use Model\BookingModel;

$roomModel = new RoomModel();
$bookingModel = new BookingModel();

echo "=== 1. TEST GET ALL ROOMS FOR CLIENT ===\n";
$rooms = $roomModel->getAllForClient();
echo "Total rooms fetched: " . count($rooms) . "\n";
if (!empty($rooms)) {
    $first = $rooms[0];
    echo "First room: " . ($first['name'] ?? $first['room_number']) . "\n";
    echo "Hour price: " . number_format($first['effective_price_hour']) . " VND\n";
    echo "Overnight price: " . number_format($first['effective_price_overnight']) . " VND\n";
    echo "Day price: " . number_format($first['effective_price_day']) . " VND\n";
}

echo "\n=== 2. TEST FILTER VIP ROOMS ===\n";
$vipRooms = $roomModel->getAllForClient(['room_type' => 'VIP']);
echo "Total VIP rooms: " . count($vipRooms) . "\n";

echo "\n=== 3. TEST FILTER STANDARD ROOMS ===\n";
$stdRooms = $roomModel->getAllForClient(['room_type' => 'Standard']);
echo "Total Standard rooms: " . count($stdRooms) . "\n";

echo "\n=== 4. TEST CREATE HOURLY BOOKING ===\n";
$testCode = 'TEST_H_' . time();
$sampleRoom = $rooms[0];
$bookingData = [
    'booking_code'     => $testCode,
    'user_id'          => null,
    'customer_name'    => 'Nguyễn Văn Test',
    'customer_email'   => 'test@example.com',
    'customer_phone'   => '0987654321',
    'total_amount'     => (float)$sampleRoom['effective_price_hour'] * 2,
    'payment_status'   => 'unpaid',
    'booking_status'   => 'pending',
    'special_requests' => 'Test đặt phòng theo giờ',
    'payment_method'   => 'cash',
    'booking_type'     => 'hourly',
    'rental_hours'     => 2,
    'check_in_time'    => '14:00',
    'check_out_time'   => '16:00'
];

$detailData = [
    'room_type_id'    => $sampleRoom['room_type_id'],
    'room_id'         => $sampleRoom['id'],
    'check_in'        => date('Y-m-d'),
    'check_out'       => date('Y-m-d'),
    'price_per_night' => (float)$sampleRoom['effective_price_hour'],
    'nights'          => 0,
    'booking_type'    => 'hourly',
    'rental_hours'    => 2,
    'subtotal'        => (float)$sampleRoom['effective_price_hour'] * 2
];

$res = $bookingModel->createBooking($bookingData, $detailData);
if ($res) {
    echo "Hourly Booking created successfully! ID: " . $res['id'] . ", Code: " . $res['booking_code'] . "\n";
    
    // Check retrieved booking
    $retrieved = $bookingModel->getByCode($testCode);
    echo "Retrieved Booking Type: " . $retrieved['booking_type'] . ", Hours: " . $retrieved['rental_hours'] . ", Total: " . number_format($retrieved['total_amount']) . " VND\n";
} else {
    echo "Failed to create booking!\n";
}

echo "\n=== PIPELINE TEST FINISHED ===\n";

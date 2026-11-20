<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';
require_once __DIR__ . '/../Model/RoomModel.php';

$roomModel = new Model\RoomModel();

// 1. Create a test room with custom attributes
$testNumber = 'TEST-' . rand(100, 999);
$newId = $roomModel->create([
    ':room_type_id'   => 1, // VIP (tag phân loại)
    ':room_number'    => $testNumber,
    ':floor'          => 4,
    ':max_guests'     => 4,
    ':price'          => 2800000.00,
    ':image_url'      => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800',
    ':bed_type'       => '2 Giường King Cỡ Lớn',
    ':size_m2'        => 75,
    ':view_direction' => 'Direct Ocean View',
    ':status'         => 'available',
    ':notes'          => 'Phòng thử nghiệm tùy chỉnh thông số riêng'
]);

echo "Created test room ID: {$newId}\n";

// 2. Fetch it
$room = $roomModel->getById($newId);
echo "Fetched room: {$room['room_number']} | Type: {$room['room_type_name']} | Guests: {$room['effective_guests']} | Price: {$room['effective_price']} | Bed: {$room['effective_bed_type']} | View: {$room['effective_view_direction']}\n";

// 3. Update it
$roomModel->update($newId, [
    'room_type_id'   => 2, // Standard
    'room_number'    => $testNumber . '-UPDATED',
    'floor'          => 3,
    'max_guests'     => 3,
    'price'          => 1500000.00,
    'image_url'      => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800',
    'bed_type'       => '1 Queen Bed',
    'size_m2'        => 42,
    'view_direction' => 'Garden View',
    'status'         => 'cleaning',
    'notes'          => 'Đã sửa thông tin'
]);

$updatedRoom = $roomModel->getById($newId);
echo "Updated room: {$updatedRoom['room_number']} | Type: {$updatedRoom['room_type_name']} | Status: {$updatedRoom['status']} | Price: {$updatedRoom['effective_price']}\n";

// 4. Delete it
$deleted = $roomModel->delete($newId);
echo "Deleted test room: " . ($deleted ? "SUCCESS" : "FAILED") . "\n";

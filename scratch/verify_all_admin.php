<?php
require_once __DIR__ . '/../Core/Config.php';
require_once __DIR__ . '/../Core/DB.php';
require_once __DIR__ . '/../Model/HotelModel.php';
require_once __DIR__ . '/../Model/RoomTypeModel.php';
require_once __DIR__ . '/../Model/RoomModel.php';
require_once __DIR__ . '/../Model/BookingModel.php';
require_once __DIR__ . '/../Model/PaymentModel.php';
require_once __DIR__ . '/../Model/ReviewModel.php';
require_once __DIR__ . '/../Model/UserModel.php';

$hotelM = new Model\HotelModel();
$rtM = new Model\RoomTypeModel();
$rM = new Model\RoomModel();
$bM = new Model\BookingModel();
$pM = new Model\PaymentModel();
$revM = new Model\ReviewModel();
$uM = new Model\UserModel();

echo "1. Hotel: " . json_encode($hotelM->getHotelManager()['name']) . "\n";
echo "2. Room Types Count: " . count($rtM->getAllWithFilter()) . "\n";
echo "3. Physical Rooms Count: " . count($rM->getAllWithDetails()) . "\n";
echo "4. Dashboard Stats: " . json_encode($bM->getDashboardStats()) . "\n";
echo "5. Bookings Count: " . count($bM->getAllForAdmin()) . "\n";
echo "6. Recent Payments Count: " . count($pM->getRecentPayments(5)) . "\n";
echo "7. Reviews Count: " . count($revM->getAllForAdmin()) . "\n";
echo "8. Users Count: " . count($uM->getAllUsers()) . "\n";
echo "ALL ADMIN DATA MODELS FUNCTIONING NORMALLY.\n";

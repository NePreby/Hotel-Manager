<?php
// ==============================================================
// CONTROLLER: BOOKING (QUY TRÌNH ĐẶT PHÒNG & XÁC NHẬN - 3 HÌNH THỨC)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Core\Helper;
use Model\RoomTypeModel;
use Model\RoomModel;
use Model\BookingModel;

class Booking extends Controller {
    private RoomTypeModel $roomTypeModel;
    private RoomModel $roomModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->roomTypeModel = $this->model('RoomTypeModel');
        $this->roomModel = $this->model('RoomModel');
        $this->bookingModel = $this->model('BookingModel');
    }

    /**
     * Màn hình xác nhận đặt phòng và thông tin khách lưu trú
     */
    public function index(): void {
        $roomId = (int)($_GET['room_id'] ?? 0);
        $roomTypeId = (int)($_GET['room_type_id'] ?? 0);

        // Nạp thông tin phòng cụ thể
        $room = null;
        if ($roomId > 0) {
            $room = $this->roomModel->getById($roomId);
        }
        if (!$room && $roomTypeId > 0) {
            $rooms = $this->roomModel->getByType($roomTypeId);
            if (!empty($rooms[0]['id'])) {
                $room = $this->roomModel->getById((int)$rooms[0]['id']);
                $roomId = (int)$room['id'];
            }
        }

        if (!$room) {
            $this->redirect('room');
        }

        $bookingType = $_GET['booking_type'] ?? 'daily';
        if (!in_array($bookingType, ['hourly', 'overnight', 'daily'])) {
            $bookingType = 'daily';
        }

        $today = date('Y-m-d');
        $checkIn = $today;
        $checkOut = $today;
        $checkInTime = '14:00';
        $checkOutTime = '12:00';
        $rentalHours = null;
        $nights = 1;
        $unitPrice = 0;
        $totalAmount = 0;

        $priceHour = (float)($room['effective_price_hour'] ?? 100000);
        $priceOvernight = (float)($room['effective_price_overnight'] ?? 650000);
        $priceDay = (float)($room['effective_price_day'] ?? 1200000);

        if ($bookingType === 'hourly') {
            $checkIn = $_GET['hourly_date'] ?? ($_GET['check_in'] ?? $today);
            $checkOut = $checkIn;
            $checkInTime = $_GET['check_in_time'] ?? '14:00';
            $rentalHours = max(1, min(12, (int)($_GET['hours'] ?? 2)));
            
            // Tính giờ trả phòng
            $inHour = (int)explode(':', $checkInTime)[0];
            $outHour = $inHour + $rentalHours;
            $checkOutTime = sprintf('%02d:00', min(23, $outHour));

            $unitPrice = $priceHour;
            $totalAmount = $priceHour * $rentalHours;
            $nights = 0;
        } elseif ($bookingType === 'overnight') {
            $checkIn = $_GET['overnight_date'] ?? ($_GET['check_in'] ?? $today);
            $checkOut = date('Y-m-d', strtotime($checkIn . ' + 1 day'));
            $checkInTime = '21:00';
            $checkOutTime = '11:00';
            $rentalHours = null;

            $unitPrice = $priceOvernight;
            $totalAmount = $priceOvernight;
            $nights = 1;
        } else {
            // Cả ngày (daily)
            $checkIn = $_GET['check_in'] ?? date('Y-m-d', strtotime('+1 day'));
            $checkOut = $_GET['check_out'] ?? date('Y-m-d', strtotime($checkIn . ' + 1 day'));
            if ($checkOut <= $checkIn) {
                $checkOut = date('Y-m-d', strtotime($checkIn . ' + 1 day'));
            }
            $checkInTime = '14:00';
            $checkOutTime = '12:00';
            $nights = Helper::calculateNights($checkIn, $checkOut);
            if ($nights < 1) $nights = 1;

            $unitPrice = $priceDay;
            $totalAmount = $priceDay * $nights;
            $rentalHours = null;
        }

        $user = Session::user();

        $this->view('BookingView', [
            'pageTitle'    => 'Xác nhận Đặt phòng | Hotel Manager',
            'room'         => $room,
            'bookingType'  => $bookingType,
            'checkIn'      => $checkIn,
            'checkOut'     => $checkOut,
            'checkInTime'  => $checkInTime,
            'checkOutTime' => $checkOutTime,
            'rentalHours'  => $rentalHours,
            'nights'       => $nights,
            'unitPrice'    => $unitPrice,
            'totalAmount'  => $totalAmount,
            'user'         => $user
        ]);
    }

    /**
     * Tiếp nhận và lưu thông tin đơn đặt phòng vào cơ sở dữ liệu
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('room');
        }

        $roomId = (int)($_POST['room_id'] ?? 0);
        $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
        $bookingType = $_POST['booking_type'] ?? 'daily';
        if (!in_array($bookingType, ['hourly', 'overnight', 'daily'])) {
            $bookingType = 'daily';
        }

        $checkIn = $_POST['check_in'] ?? '';
        $checkOut = $_POST['check_out'] ?? '';
        $checkInTime = $_POST['check_in_time'] ?? null;
        $checkOutTime = $_POST['check_out_time'] ?? null;
        $rentalHours = !empty($_POST['rental_hours']) ? (int)$_POST['rental_hours'] : null;

        $customerName = trim($_POST['customer_name'] ?? '');
        $customerEmail = trim($_POST['customer_email'] ?? '');
        $customerPhone = trim($_POST['customer_phone'] ?? '');
        $specialRequests = trim($_POST['special_requests'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? 'vnpay';

        if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($checkIn) || empty($checkOut)) {
            Session::setFlash('error', 'Vui lòng điền đầy đủ các thông tin cá nhân và thời gian nhận/trả phòng.');
            $this->redirect("booking?room_id={$roomId}&booking_type={$bookingType}");
        }

        $room = $this->roomModel->getById($roomId);
        if (!$room) {
            $this->redirect('room');
        }
        $roomTypeId = (int)$room['room_type_id'];

        // Tính toán lại giá an toàn phía Backend
        $priceHour = (float)($room['effective_price_hour'] ?? 100000);
        $priceOvernight = (float)($room['effective_price_overnight'] ?? 650000);
        $priceDay = (float)($room['effective_price_day'] ?? 1200000);

        $totalAmount = 0;
        $nights = 1;
        $unitPrice = 0;

        if ($bookingType === 'hourly') {
            $rentalHours = max(1, min(12, $rentalHours ?: 2));
            $unitPrice = $priceHour;
            $totalAmount = $priceHour * $rentalHours;
            $nights = 0;
        } elseif ($bookingType === 'overnight') {
            $unitPrice = $priceOvernight;
            $totalAmount = $priceOvernight;
            $nights = 1;
            $rentalHours = null;
        } else {
            $nights = Helper::calculateNights($checkIn, $checkOut);
            if ($nights < 1) $nights = 1;
            $unitPrice = $priceDay;
            $totalAmount = $priceDay * $nights;
            $rentalHours = null;
        }

        $bookingCode = Helper::generateBookingCode();
        $user = Session::user();
        $userId = $user ? (int)$user['id'] : null;

        $bookingData = [
            'booking_code'     => $bookingCode,
            'user_id'          => $userId,
            'customer_name'    => $customerName,
            'customer_email'   => $customerEmail,
            'customer_phone'   => $customerPhone,
            'total_amount'     => $totalAmount,
            'payment_status'   => 'unpaid',
            'booking_status'   => ($paymentMethod === 'cash') ? 'confirmed' : 'pending',
            'special_requests' => $specialRequests,
            'payment_method'   => $paymentMethod,
            'booking_type'     => $bookingType,
            'rental_hours'     => $rentalHours,
            'check_in_time'    => $checkInTime,
            'check_out_time'   => $checkOutTime
        ];

        $detailData = [
            'room_type_id'    => $roomTypeId,
            'room_id'         => $roomId,
            'check_in'        => $checkIn,
            'check_out'       => $checkOut,
            'price_per_night' => $unitPrice,
            'nights'          => $nights,
            'booking_type'    => $bookingType,
            'rental_hours'    => $rentalHours,
            'subtotal'        => $totalAmount
        ];

        $newBooking = $this->bookingModel->createBooking($bookingData, $detailData);
        if (!$newBooking) {
            Session::setFlash('error', 'Có lỗi xảy ra khi tạo đơn đặt phòng. Vui lòng thử lại sau ít phút.');
            $this->redirect("booking?room_id={$roomId}&booking_type={$bookingType}");
        }

        // Điều hướng theo phương thức thanh toán
        if ($paymentMethod === 'vnpay') {
            $bankCode = trim($_POST['bank_code'] ?? '');
            $suffix = !empty($bankCode) ? "?bank_code=" . urlencode($bankCode) : "";
            $this->redirect("payment/create/{$bookingCode}{$suffix}");
        } else {
            Session::setFlash('success', "Đặt phòng thành công! Mã đặt phòng của quý khách là {$bookingCode}.");
            $this->redirect("payment/result?code={$bookingCode}&status=success");
        }
    }
}

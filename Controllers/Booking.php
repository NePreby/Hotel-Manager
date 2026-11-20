<?php
// ==============================================================
// CONTROLLER: BOOKING (QUY TRÌNH ĐẶT PHÒNG & XÁC NHẬN)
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
        $roomTypeId = (int)($_GET['room_type_id'] ?? 0);
        $today = date('Y-m-d');
        $checkIn = $_GET['check_in'] ?? date('Y-m-d', strtotime('+1 day'));
        $checkOut = $_GET['check_out'] ?? date('Y-m-d', strtotime('+3 days'));

        if ($roomTypeId <= 0) {
            $this->redirect('room');
        }

        // Kiểm tra ràng buộc ngày nhận và trả phòng
        if ($checkIn <= $today) {
            Session::setFlash('error', 'Ngày nhận phòng phải sau ngày hiện tại (tối thiểu từ ngày mai).');
            $this->redirect("room/detail/{$roomTypeId}");
        }
        if ($checkOut < $checkIn) {
            Session::setFlash('error', 'Ngày trả phòng phải lớn hơn hoặc bằng ngày nhận phòng.');
            $this->redirect("room/detail/{$roomTypeId}");
        }

        $room = $this->roomTypeModel->getById($roomTypeId);
        if (!$room) {
            $this->redirect('room');
        }

        // Kiểm tra phòng trống
        $available = $this->roomModel->countAvailableRooms($roomTypeId, $checkIn, $checkOut);
        if ($available <= 0) {
            Session::setFlash('error', 'Rất tiếc, loại phòng này đã hết phòng trống trong khoảng thời gian đã chọn.');
            $this->redirect("room/detail/{$roomTypeId}");
        }

        $nights = Helper::calculateNights($checkIn, $checkOut);
        $totalAmount = $room['base_price'] * $nights;

        $user = Session::user();

        $this->view('BookingView', [
            'pageTitle'   => 'Xác nhận Đặt phòng | Hotel Manager',
            'room'        => $room,
            'checkIn'     => $checkIn,
            'checkOut'    => $checkOut,
            'nights'      => $nights,
            'totalAmount' => $totalAmount,
            'user'        => $user
        ]);
    }

    /**
     * Tiếp nhận và lưu thông tin đơn đặt phòng
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('room');
        }

        $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
        $checkIn = $_POST['check_in'] ?? '';
        $checkOut = $_POST['check_out'] ?? '';
        $customerName = trim($_POST['customer_name'] ?? '');
        $customerEmail = trim($_POST['customer_email'] ?? '');
        $customerPhone = trim($_POST['customer_phone'] ?? '');
        $specialRequests = trim($_POST['special_requests'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? 'vnpay';

        if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($checkIn) || empty($checkOut)) {
            Session::setFlash('error', 'Vui lòng điền đầy đủ các thông tin cá nhân và thời gian nhận/trả phòng.');
            $this->redirect("booking?room_type_id={$roomTypeId}&check_in={$checkIn}&check_out={$checkOut}");
        }

        // Ràng buộc thời gian nhận & trả phòng
        $today = date('Y-m-d');
        if ($checkIn <= $today) {
            Session::setFlash('error', 'Ngày nhận phòng phải sau ngày hiện tại (tối thiểu từ ngày mai).');
            $this->redirect("booking?room_type_id={$roomTypeId}&check_in={$checkIn}&check_out={$checkOut}");
        }
        if ($checkOut < $checkIn) {
            Session::setFlash('error', 'Ngày trả phòng phải lớn hơn hoặc bằng ngày nhận phòng.');
            $this->redirect("booking?room_type_id={$roomTypeId}&check_in={$checkIn}&check_out={$checkOut}");
        }

        $room = $this->roomTypeModel->getById($roomTypeId);
        if (!$room) {
            $this->redirect('room');
        }

        // Kiểm tra lại phòng trống thời gian thực để ngăn chặn overbooking
        $available = $this->roomModel->countAvailableRooms($roomTypeId, $checkIn, $checkOut);
        if ($available <= 0) {
            Session::setFlash('error', 'Rất tiếc, phòng đã được đặt bởi khách hàng khác trong lúc thao tác. Quý khách vui lòng chọn phòng khác.');
            $this->redirect('room');
        }

        $nights = Helper::calculateNights($checkIn, $checkOut);
        $totalAmount = $room['base_price'] * $nights;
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
            'payment_method'   => $paymentMethod
        ];

        $detailData = [
            'room_type_id'    => $roomTypeId,
            'check_in'        => $checkIn,
            'check_out'       => $checkOut,
            'price_per_night' => $room['base_price'],
            'nights'          => $nights,
            'subtotal'        => $totalAmount
        ];

        $newBooking = $this->bookingModel->createBooking($bookingData, $detailData);
        if (!$newBooking) {
            Session::setFlash('error', 'Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại sau ít phút.');
            $this->redirect("booking?room_type_id={$roomTypeId}&check_in={$checkIn}&check_out={$checkOut}");
        }

        // Điều hướng theo phương thức thanh toán
        if ($paymentMethod === 'vnpay') {
            $this->redirect("payment/create/{$bookingCode}");
        } else {
            Session::setFlash('success', "Đặt phòng thành công! Mã đặt phòng của quý khách là {$bookingCode}.");
            $this->redirect("payment/result?code={$bookingCode}&status=success");
        }
    }
}

<?php
// ==============================================================
// CONTROLLER: PROFILE (HỒ SƠ KHÁCH HÀNG, LỊCH SỬ CHUYẾN ĐI & HỦY PHÒNG)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Core\Helper;
use Model\BookingModel;
use Model\UserModel;

class Profile extends Controller {
    public function __construct() {
        $this->requireAuth();
    }

    /**
     * Màn hình tổng quan hồ sơ hội viên và danh sách lịch sử đặt phòng
     */
    public function index(): void {
        $currentUser = Session::user();
        $userModel = new UserModel();
        $user = $userModel->findById((int)$currentUser['id']);

        $bookingModel = new BookingModel();
        $bookings = $bookingModel->getByUserId((int)$user['id']);

        $this->view('HistoryView', [
            'pageTitle' => 'Hồ sơ & Lịch sử Đặt phòng | AuraStay Club',
            'user'      => $user,
            'bookings'  => $bookings
        ]);
    }

    /**
     * Khách hàng gửi yêu cầu Hủy đặt phòng
     */
    public function cancel(mixed $bookingId = null): void {
        $id = (int)$bookingId;
        $currentUser = Session::user();

        if ($id <= 0) {
            $this->redirect('profile');
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->getById($id);

        if (!$booking || (int)$booking['user_id'] !== (int)$currentUser['id']) {
            Session::setFlash('error', 'Không tìm thấy đơn đặt phòng hoặc bạn không có quyền hủy đơn này.');
            $this->redirect('profile');
        }

        if ($booking['booking_status'] === 'checked_in' || $booking['booking_status'] === 'checked_out') {
            Session::setFlash('error', 'Không thể hủy đơn đặt phòng đã nhận phòng hoặc đã hoàn thành kỳ nghỉ.');
            $this->redirect('profile');
        }

        $success = $bookingModel->cancelBooking($id, (int)$currentUser['id']);
        if ($success) {
            Session::setFlash('success', "Đã hủy thành công đơn đặt phòng #{$booking['booking_code']}.");
        } else {
            Session::setFlash('error', 'Không thể thực hiện hủy đơn lúc này.');
        }

        $this->redirect('profile');
    }

    /**
     * Cập nhật thông tin tài khoản cá nhân
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['full_name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $currentUser = Session::user();

            if (!empty($name)) {
                $userModel = new UserModel();
                $userModel->updateProfile((int)$currentUser['id'], $name, $phone);

                $updated = $userModel->findById((int)$currentUser['id']);
                Session::loginUser($updated);

                Session::setFlash('success', 'Cập nhật thông tin hồ sơ thành công.');
            }
        }
        $this->redirect('profile');
    }
}

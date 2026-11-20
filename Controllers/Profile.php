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
    private UserModel $userModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->requireAuth();
        $this->userModel = $this->model('UserModel');
        $this->bookingModel = $this->model('BookingModel');
    }

    /**
     * Màn hình tổng quan hồ sơ hội viên và danh sách lịch sử đặt phòng
     */
    public function index(): void {
        $currentUser = Session::user();
        $user = $this->userModel->findById((int)$currentUser['id']);
        $bookings = $this->bookingModel->getByUserId((int)$user['id']);

        $this->view('HistoryView', [
            'pageTitle' => 'Hồ sơ & Lịch sử Đặt phòng | Hotel Manager',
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

        $booking = $this->bookingModel->getById($id);

        if (!$booking || (int)$booking['user_id'] !== (int)$currentUser['id']) {
            Session::setFlash('error', 'Không tìm thấy đơn đặt phòng hoặc bạn không có quyền hủy đơn này.');
            $this->redirect('profile');
        }

        if ($booking['booking_status'] === 'checked_in' || $booking['booking_status'] === 'checked_out') {
            Session::setFlash('error', 'Không thể hủy đơn đặt phòng đã nhận phòng hoặc đã hoàn thành kỳ nghỉ.');
            $this->redirect('profile');
        }

        $success = $this->bookingModel->cancelBooking($id, (int)$currentUser['id']);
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
                $this->userModel->updateProfile((int)$currentUser['id'], $name, $phone);

                $updated = $this->userModel->findById((int)$currentUser['id']);
                Session::loginUser($updated);

                Session::setFlash('success', 'Cập nhật thông tin hồ sơ thành công.');
            }
        }
        $this->redirect('profile');
    }
}

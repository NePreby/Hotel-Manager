<?php
// ==============================================================
// CONTROLLER: ADMIN BOOKING (QUẢN LÝ ĐẶT PHÒNG, CHECK-IN / CHECK-OUT)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\BookingModel;
use Model\RoomModel;

class AdminBooking extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Danh sách toàn bộ đơn đặt phòng của hệ thống
     */
    public function index(): void {
        $status = $_GET['status'] ?? null;
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();

        $bookings = $bookingModel->getAllForAdmin($status);
        $rooms = $roomModel->getAllWithDetails();

        $this->view('AdminBookingView', [
            'pageTitle'      => 'Quản lý Đặt phòng & Lưu trú | Hotel Manager Admin',
            'bookings'       => $bookings,
            'currentStatus'  => $status,
            'availableRooms' => $rooms
        ]);
    }

    /**
     * Cập nhật trạng thái nghiệp vụ đơn đặt phòng (Check-in, Check-out, Hủy đơn)
     */
    public function update_status(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['booking_id'] ?? 0);
            $status = $_POST['status'] ?? 'pending';

            $valid = ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'];
            if ($id > 0 && in_array($status, $valid)) {
                $bookingModel = new BookingModel();
                $booking = $bookingModel->getById($id);

                $bookingModel->updateBookingStatus($id, $status);

                // Nếu check-in và có phòng vật lý được gán, cập nhật phòng sang 'occupied'
                if ($status === 'checked_in' && !empty($booking['room_id'])) {
                    $roomModel = new RoomModel();
                    $roomModel->updateStatus((int)$booking['room_id'], 'occupied');
                }
                // Nếu check-out, chuyển phòng sang 'cleaning' để dọn dẹp
                if ($status === 'checked_out' && !empty($booking['room_id'])) {
                    $roomModel = new RoomModel();
                    $roomModel->updateStatus((int)$booking['room_id'], 'cleaning');
                }

                Session::setFlash('success', "Cập nhật trạng thái đơn đặt phòng thành công.");
            }
        }
        $this->redirect('adminBooking');
    }

    /**
     * Gán phòng vật lý cho đơn đặt phòng
     */
    public function assign_room(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $bookingId = (int)($_POST['booking_id'] ?? 0);
            $roomId = (int)($_POST['room_id'] ?? 0);

            if ($bookingId > 0 && $roomId > 0) {
                $bookingModel = new BookingModel();
                $bookingModel->assignRoom($bookingId, $roomId);
                Session::setFlash('success', "Đã gán phòng vật lý thành công cho đơn đặt phòng.");
            }
        }
        $this->redirect('adminBooking');
    }
}

<?php
// ==============================================================
// CONTROLLER: ADMIN ROOM (QUẢN LÝ PHÒNG & SƠ ĐỒ BUỒNG PHÒNG HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\RoomModel;
use Model\RoomTypeModel;
use Model\HotelModel;

class AdminRoom extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Sơ đồ buồng phòng và danh sách phòng vật lý
     */
    public function index(): void {
        $roomModel = new RoomModel();
        $roomTypeModel = new RoomTypeModel();
        $hotelModel = new HotelModel();

        $rooms = $roomModel->getAllWithDetails();
        $roomTypes = $roomTypeModel->getAllWithFilter();
        $hotel = $hotelModel->getHotelManager();

        $this->view('AdminRoomView', [
            'pageTitle' => 'Sơ đồ Buồng phòng & Quản lý Phòng | Hotel Manager Admin',
            'rooms'     => $rooms,
            'roomTypes' => $roomTypes,
            'hotel'     => $hotel
        ]);
    }

    /**
     * Cập nhật nhanh trạng thái phòng (available, occupied, cleaning, maintenance)
     */
    public function update_status(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            $status = $_POST['status'] ?? 'available';

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if ($roomId > 0 && in_array($status, $validStatuses)) {
                $roomModel = new RoomModel();
                $roomModel->updateStatus($roomId, $status);
                Session::setFlash('success', "Đã cập nhật trạng thái phòng thành công.");
            }
        }
        $this->redirect('adminRoom');
    }

    /**
     * Thêm phòng vật lý mới vào hệ thống Hotel Manager
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomTypeId <= 0 || empty($roomNumber)) {
                Session::setFlash('error', "Vui lòng nhập đầy đủ loại phòng và số phòng hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            if ($roomModel->isRoomNumberExists($roomNumber)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã tồn tại trong hệ thống Hotel Manager. Vui lòng chọn số khác.");
                $this->redirect('adminRoom');
                return;
            }

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if (!in_array($status, $validStatuses)) {
                $status = 'available';
            }

            $roomModel->create([
                ':room_type_id' => $roomTypeId,
                ':room_number'  => $roomNumber,
                ':floor'        => max(1, $floor),
                ':status'       => $status,
                ':notes'        => $notes
            ]);
            Session::setFlash('success', "Đã thêm mới phòng {$roomNumber} thành công.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Chỉnh sửa thông tin phòng vật lý
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomId <= 0 || $roomTypeId <= 0 || empty($roomNumber)) {
                Session::setFlash('error', "Dữ liệu cập nhật phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            $currentRoom = $roomModel->getById($roomId);
            if (!$currentRoom) {
                Session::setFlash('error', "Không tìm thấy phòng cần chỉnh sửa trong hệ thống.");
                $this->redirect('adminRoom');
                return;
            }

            if ($roomModel->isRoomNumberExists($roomNumber, $roomId)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã được sử dụng bởi một phòng khác.");
                $this->redirect('adminRoom');
                return;
            }

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if (!in_array($status, $validStatuses)) {
                $status = 'available';
            }

            $roomModel->update($roomId, [
                'room_type_id' => $roomTypeId,
                'room_number'  => $roomNumber,
                'floor'        => max(1, $floor),
                'status'       => $status,
                'notes'        => $notes
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin phòng {$roomNumber} thành công.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Xóa phòng vật lý khỏi hệ thống
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);

            if ($roomId <= 0) {
                Session::setFlash('error', "Mã phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            $room = $roomModel->getById($roomId);
            if (!$room) {
                Session::setFlash('error', "Phòng không tồn tại hoặc đã bị xóa trước đó.");
                $this->redirect('adminRoom');
                return;
            }

            // Kiểm tra an toàn: Không cho xóa nếu đang gắn với đơn đặt phòng chưa hủy
            if ($roomModel->hasActiveBookings($roomId)) {
                Session::setFlash('error', "Không thể xóa phòng {$room['room_number']} vì đang có lịch đặt phòng chưa hoàn tất. Vui lòng chuyển trạng thái phòng sang 'Bảo trì' thay vì xóa.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel->delete($roomId);
            Session::setFlash('success', "Đã xóa phòng {$room['room_number']} khỏi hệ thống.");
        }
        $this->redirect('adminRoom');
    }
}

<?php
// ==============================================================
// CONTROLLER: ADMIN ROOM (QUẢN LÝ PHÒNG & SƠ ĐỒ BUỒNG PHÒNG)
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
        $hotels = $hotelModel->getAll();

        $this->view('AdminRoomView', [
            'pageTitle' => 'Sơ đồ Buồng phòng & Quản lý Phòng | Hotel Manager Admin',
            'rooms'     => $rooms,
            'roomTypes' => $roomTypes,
            'hotels'    => $hotels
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
     * Thêm phòng vật lý mới
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomTypeId > 0 && !empty($roomNumber)) {
                $roomModel = new RoomModel();
                $roomModel->create([
                    ':room_type_id' => $roomTypeId,
                    ':room_number'  => $roomNumber,
                    ':floor'        => $floor,
                    ':status'       => $status,
                    ':notes'        => $notes
                ]);
                Session::setFlash('success', "Đã thêm phòng {$roomNumber} vào hệ thống.");
            }
        }
        $this->redirect('adminRoom');
    }
}

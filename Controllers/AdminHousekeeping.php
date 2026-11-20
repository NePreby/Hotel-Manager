<?php
// ==============================================================
// CONTROLLER: ADMIN HOUSEKEEPING (QUẢN LÝ BUỒNG PHÒNG & TRẠNG THÁI PHÒNG)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Core\Helper;
use Model\RoomModel;
use Model\RoomTypeModel;
use Model\HotelModel;

class AdminHousekeeping extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Màn hình Quản lý Buồng phòng & Sơ đồ Ma trận Trạng thái phòng thời gian thực
     */
    public function index(): void {
        $roomModel = new RoomModel();
        $roomTypeModel = new RoomTypeModel();
        $hotelModel = new HotelModel();

        $rooms = $roomModel->getAllWithDetails();
        $stats = $roomModel->getStatusStats();
        $floors = $roomModel->getDistinctFloors();
        $roomTypes = $roomTypeModel->getAllWithFilter();
        $hotel = $hotelModel->getHotelManager();

        $this->view('AdminHousekeepingView', [
            'pageTitle' => 'Quản lý Buồng phòng & Trạng thái | Hotel Manager Admin',
            'rooms'     => $rooms,
            'stats'     => $stats,
            'floors'    => $floors,
            'roomTypes' => $roomTypes,
            'hotel'     => $hotel
        ]);
    }

    /**
     * Cập nhật trạng thái buồng phòng (available, occupied, cleaning, maintenance)
     */
    public function update_status(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            $status = $_POST['status'] ?? 'available';

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if ($roomId > 0 && in_array($status, $validStatuses)) {
                $roomModel = new RoomModel();
                $room = $roomModel->getById($roomId);
                $roomModel->updateStatus($roomId, $status);

                $statusName = Helper::translateStatus($status);
                Session::setFlash('success', "Đã đổi trạng thái phòng {$room['room_number']} sang \"{$statusName}\".");
            }
        }
        $this->redirect('adminHousekeeping');
    }

    /**
     * Phím tắt 1-click: Hoàn tất dọn dẹp vệ sinh phòng -> chuyển về Trống (Available)
     */
    public function mark_cleaned(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            if ($roomId > 0) {
                $roomModel = new RoomModel();
                $room = $roomModel->getById($roomId);
                $roomModel->updateStatus($roomId, 'available');
                Session::setFlash('success', "Phòng {$room['room_number']} đã dọn dẹp xong và sẵn sàng đón khách.");
            }
        }
        $this->redirect('adminHousekeeping');
    }
}

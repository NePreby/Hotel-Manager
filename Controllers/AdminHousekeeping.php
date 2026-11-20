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
    private RoomModel $roomModel;
    private RoomTypeModel $roomTypeModel;
    private HotelModel $hotelModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->roomModel = $this->model('RoomModel');
        $this->roomTypeModel = $this->model('RoomTypeModel');
        $this->hotelModel = $this->model('HotelModel');
    }

    /**
     * Màn hình Quản lý Buồng phòng & Sơ đồ Ma trận Trạng thái phòng thời gian thực
     */
    public function index(): void {
        $rooms = $this->roomModel->getAllWithDetails();
        $stats = $this->roomModel->getStatusStats();
        $floors = $this->roomModel->getDistinctFloors();
        $roomTypes = $this->roomTypeModel->getAllWithFilter();
        $hotel = $this->hotelModel->getHotelManager();

        $this->view('AdminHousekeepingView', [
            'pageTitle' => 'Quản lý Buồng phòng | Hotel Manager Admin',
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
                $room = $this->roomModel->getById($roomId);
                $this->roomModel->updateStatus($roomId, $status);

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
                $room = $this->roomModel->getById($roomId);
                $this->roomModel->updateStatus($roomId, 'available');
                Session::setFlash('success', "Phòng {$room['room_number']} đã dọn dẹp xong và sẵn sàng đón khách.");
            }
        }
        $this->redirect('adminHousekeeping');
    }
}

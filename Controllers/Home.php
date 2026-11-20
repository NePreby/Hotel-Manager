<?php
// ==============================================================
// CONTROLLER: HOME (TRANG CHỦ KHÁCH SẠN HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;
use Model\RoomTypeModel;

class Home extends Controller {
    private HotelModel $hotelModel;
    private RoomTypeModel $roomTypeModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
        $this->roomTypeModel = $this->model('RoomTypeModel');
    }

    public function index(): void {
        $hotel = $this->hotelModel->getHotelManager();
        $allRooms = $this->roomTypeModel->getAllWithFilter();

        $this->view('HomeView', [
            'pageTitle'     => 'Hotel Manager | Khách Sạn & Khu Nghỉ Dưỡng 5 Sao Quốc Tế',
            'hotel'         => $hotel,
            'featuredRooms' => array_slice($allRooms, 0, 6),
            'allRoomTypes'  => $allRooms
        ]);
    }
}

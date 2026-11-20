<?php
// ==============================================================
// CONTROLLER: HOME (TRANG CHỦ KHÁCH SẠN HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;
use Model\RoomModel;
use Model\RoomTypeModel;

class Home extends Controller {
    private HotelModel $hotelModel;
    private RoomModel $roomModel;
    private RoomTypeModel $roomTypeModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
        $this->roomModel = $this->model('RoomModel');
        $this->roomTypeModel = $this->model('RoomTypeModel');
    }

    public function index(): void {
        $hotel = $this->hotelModel->getHotelManager();
        $allRooms = $this->roomModel->getAllForClient();
        $roomTypes = $this->roomTypeModel->getAllWithFilter();

        $this->view('HomeView', [
            'pageTitle'     => 'Hotel Manager | Khách Sạn 5 Sao Quốc Tế',
            'hotel'         => $hotel,
            'featuredRooms' => array_slice($allRooms, 0, 6),
            'allRooms'      => $allRooms,
            'roomTypes'     => $roomTypes
        ]);
    }
}

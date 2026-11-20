<?php
// ==============================================================
// CONTROLLER: HOME (TRANG CHỦ KHÁCH SẠN HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;
use Model\RoomTypeModel;

class Home extends Controller {
    public function index(): void {
        $hotelModel = new HotelModel();
        $roomTypeModel = new RoomTypeModel();

        $hotel = $hotelModel->getHotelManager();
        $allRooms = $roomTypeModel->getAllWithFilter();

        $this->view('HomeView', [
            'pageTitle'     => 'Hotel Manager | Khách Sạn & Khu Nghỉ Dưỡng 5 Sao Quốc Tế',
            'hotel'         => $hotel,
            'featuredRooms' => array_slice($allRooms, 0, 6),
            'allRoomTypes'  => $allRooms
        ]);
    }
}

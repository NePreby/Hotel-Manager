<?php
// ==============================================================
// CONTROLLER: HOME (TRANG CHỦ VÀ TÌM KIẾM NHANH)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;
use Model\RoomTypeModel;

class Home extends Controller {
    public function index(): void {
        $hotelModel = new HotelModel();
        $roomTypeModel = new RoomTypeModel();

        $hotels = $hotelModel->getAll();
        $featuredRooms = $roomTypeModel->getAllWithFilter();

        $this->view('HomeView', [
            'pageTitle'     => 'Hotel Manager | Hệ thống Quản lý & Đặt phòng Khách sạn',
            'hotels'        => $hotels,
            'featuredRooms' => array_slice($featuredRooms, 0, 6)
        ]);
    }
}

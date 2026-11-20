<?php
// ==============================================================
// CONTROLLER: SERVICE (TRANG DỊCH VỤ & TIỆN ÍCH RIÊNG BIỆT)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;
use Model\RoomTypeModel;

class Service extends Controller {
    /**
     * Hiển thị trang Dịch vụ & Tiện ích chuyên sâu của Hotel Manager
     */
    public function index(): void {
        $hotelModel = new HotelModel();
        $hotel = $hotelModel->getHotelManager();

        $this->view('ServiceView', [
            'pageTitle' => 'Dịch Vụ & Tiện Nghi Độc Quyền 5 Sao | Hotel Manager',
            'hotel'     => $hotel
        ]);
    }
}

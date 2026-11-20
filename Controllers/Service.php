<?php
// ==============================================================
// CONTROLLER: SERVICE (TRANG DỊCH VỤ & TIỆN ÍCH RIÊNG BIỆT)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;

class Service extends Controller {
    private HotelModel $hotelModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
    }

    /**
     * Hiển thị trang Dịch vụ & Tiện ích chuyên sâu của Hotel Manager
     */
    public function index(): void {
        $hotel = $this->hotelModel->getHotelManager();

        $this->view('ServiceView', [
            'pageTitle' => 'Dịch Vụ & Tiện Nghi Độc Quyền 5 Sao | Hotel Manager',
            'hotel'     => $hotel
        ]);
    }
}

<?php
// ==============================================================
// CONTROLLER: ABOUT (TRANG GIỚI THIỆU & THƯƠNG HIỆU HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;

class About extends Controller {
    private HotelModel $hotelModel;

    public function __construct() {
        $this->hotelModel = $this->model('HotelModel');
    }

    /**
     * Hiển thị trang giới thiệu riêng biệt về khách sạn Hotel Manager
     */
    public function index(): void {
        $hotel = $this->hotelModel->getHotelManager();

        $this->view('AboutView', [
            'pageTitle' => 'Về Chúng Tôi - Hotel Manager | Biểu Tượng Nghỉ Dưỡng Thượng Lưu',
            'hotel'     => $hotel
        ]);
    }
}

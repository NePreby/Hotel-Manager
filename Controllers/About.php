<?php
// ==============================================================
// CONTROLLER: ABOUT (TRANG GIỚI THIỆU & THƯƠNG HIỆU HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\HotelModel;

class About extends Controller {
    /**
     * Hiển thị trang giới thiệu riêng biệt về khách sạn Hotel Manager
     */
    public function index(): void {
        $hotelModel = new HotelModel();
        $hotel = $hotelModel->getHotelManager();

        $this->view('AboutView', [
            'pageTitle' => 'Về Chúng Tôi - Hotel Manager | Biểu Tượng Nghỉ Dưỡng Thượng Lưu',
            'hotel'     => $hotel
        ]);
    }
}

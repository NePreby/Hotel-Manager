<?php
// ==============================================================
// CONTROLLER: ADMIN HOTEL (CẤU HÌNH THÔNG TIN KHÁCH SẠN HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\HotelModel;

class AdminHotel extends Controller {
    private HotelModel $hotelModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->hotelModel = $this->model('HotelModel');
    }

    /**
     * Màn hình thông tin và cấu hình khách sạn Hotel Manager
     */
    public function index(): void {
        $hotel = $this->hotelModel->getHotelManager();

        $this->view('AdminHotelView', [
            'pageTitle' => 'Thông tin & Cấu hình Khách sạn | Hotel Manager Admin',
            'hotel'     => $hotel
        ]);
    }

    /**
     * Lưu cập nhật thông tin khách sạn Hotel Manager
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? 'Hotel Manager Luxury Hotel & Resort');
            $address = trim($_POST['address'] ?? '');
            $city = trim($_POST['city'] ?? 'Đà Nẵng');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $thumbnail = trim($_POST['thumbnail'] ?? '');
            $starRating = (int)($_POST['star_rating'] ?? 5);

            if (empty($name) || empty($address)) {
                Session::setFlash('error', "Tên khách sạn và địa chỉ không được để trống.");
                $this->redirect('adminHotel');
                return;
            }

            $this->hotelModel->update(1, [
                'name'        => $name,
                'address'     => $address,
                'city'        => $city,
                'phone'       => $phone,
                'email'       => $email,
                'description' => $description,
                'thumbnail'   => $thumbnail,
                'star_rating' => max(1, min(5, $starRating))
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin khách sạn Hotel Manager thành công.");
        }
        $this->redirect('adminHotel');
    }
}

<?php
// ==============================================================
// CONTROLLER: ROOM (DANH SÁCH, TÌM KIẾM BỘ LỌC & CHI TIẾT PHÒNG HOTEL MANAGER)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\RoomTypeModel;
use Model\HotelModel;
use Model\RoomModel;
use Model\ReviewModel;

class Room extends Controller {
    private RoomTypeModel $roomTypeModel;
    private HotelModel $hotelModel;
    private RoomModel $roomModel;
    private ReviewModel $reviewModel;

    public function __construct() {
        $this->roomTypeModel = $this->model('RoomTypeModel');
        $this->hotelModel = $this->model('HotelModel');
        $this->roomModel = $this->model('RoomModel');
        $this->reviewModel = $this->model('ReviewModel');
    }

    /**
     * Danh sách phòng của Hotel Manager và bộ lọc tiêu chí (Giờ, Ngày, Đêm)
     */
    public function index(): void {
        $filters = [
            'keyword'        => $_GET['keyword'] ?? ($_GET['city'] ?? ''),
            'room_type'      => $_GET['room_type'] ?? '',
            'bed_type'       => $_GET['bed_type'] ?? '',
            'view_direction' => $_GET['view_direction'] ?? '',
            'max_price'      => $_GET['max_price'] ?? '',
            'guests'         => $_GET['guests'] ?? '',
            'check_in'       => $_GET['check_in'] ?? '',
            'check_out'      => $_GET['check_out'] ?? '',
            'booking_type'   => $_GET['booking_type'] ?? 'daily'
        ];

        // Lấy danh sách các phòng cụ thể để khách lựa chọn
        $rooms = $this->roomModel->getAllForClient($filters);
        $hotel = $this->hotelModel->getHotelManager();
        $roomTypes = $this->roomTypeModel->getAllWithFilter();
        $floors = $this->roomModel->getDistinctFloors();

        $this->view('RoomListView', [
            'pageTitle' => 'Bộ Sưu Tập Buồng Phòng Khách Sạn | Hotel Manager',
            'rooms'     => $rooms,
            'hotel'     => $hotel,
            'filters'   => $filters,
            'roomTypes' => $roomTypes,
            'floors'    => $floors
        ]);
    }

    /**
     * Trang chi tiết một phòng cụ thể với bộ 3 mức giá (Giờ, Ngày, Đêm)
     */
    public function detail(mixed $id = null): void {
        $id = (int)$id;
        if ($id <= 0) {
            $this->redirect('room');
        }

        // Ưu tiên tìm phòng cụ thể theo ID
        $room = $this->roomModel->getById($id);
        if (!$room) {
            // Fallback: nếu ID là ID của room_type (ví dụ 1 hoặc 2)
            $type = $this->roomTypeModel->getById($id);
            if ($type) {
                // Lấy phòng đầu tiên thuộc hạng này
                $firstRoom = $this->roomModel->getByType($id);
                if (!empty($firstRoom[0])) {
                    $this->redirect("room/detail/{$firstRoom[0]['id']}");
                }
            }
            $this->redirect('room');
        }

        $typeId = (int)$room['room_type_id'];
        $images = $this->roomTypeModel->getImages($typeId);

        // Đưa ảnh riêng của phòng lên đầu album ảnh nếu có
        if (!empty($room['image_url'])) {
            array_unshift($images, [
                'image_url'  => $room['image_url'],
                'caption'    => $room['display_name'] ?? $room['name'],
                'is_primary' => 1
            ]);
        }

        $amenities = $this->roomTypeModel->getAmenities($typeId);
        $reviews = $this->reviewModel->getApprovedByRoomType($typeId);

        // Ràng buộc thời gian
        $today = date('Y-m-d');
        $checkIn = $_GET['check_in'] ?? '';
        if (empty($checkIn) || $checkIn <= $today) {
            $checkIn = date('Y-m-d', strtotime('+1 day'));
        }
        $checkOut = $_GET['check_out'] ?? '';
        if (empty($checkOut) || $checkOut < $checkIn) {
            $checkOut = date('Y-m-d', strtotime($checkIn . ' + 1 day'));
        }

        $bookingType = $_GET['booking_type'] ?? 'daily';
        $hours = max(1, (int)($_GET['hours'] ?? 2));
        $checkInTime = $_GET['check_in_time'] ?? '14:00';

        $isAvailable = $this->roomModel->isRoomAvailable($id, $checkIn, $checkOut);

        $this->view('RoomDetailView', [
            'pageTitle'    => ($room['display_name'] ?? $room['name']) . ' | Hotel Manager',
            'room'         => $room,
            'images'       => $images,
            'amenities'    => $amenities,
            'reviews'      => $reviews,
            'checkIn'      => $checkIn,
            'checkOut'     => $checkOut,
            'bookingType'  => $bookingType,
            'hours'        => $hours,
            'checkInTime'  => $checkInTime,
            'isAvailable'  => $isAvailable
        ]);
    }

    /**
     * API kiểm tra phòng trống theo thời gian thực (AJAX)
     */
    public function check(): void {
        $roomId = (int)($_GET['room_id'] ?? 0);
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';

        if (!$roomId || empty($checkIn) || empty($checkOut)) {
            $this->json(['status' => 'error', 'message' => 'Dữ liệu kiểm tra không hợp lệ'], 400);
        }

        $isAvailable = $this->roomModel->isRoomAvailable($roomId, $checkIn, $checkOut);

        $this->json([
            'status'          => 'success',
            'room_id'         => $roomId,
            'is_available'    => $isAvailable
        ]);
    }
}

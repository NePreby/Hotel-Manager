<?php
// ==============================================================
// CONTROLLER: ROOM (DANH SÁCH, TÌM KIẾM BỘ LỌC & CHI TIẾT PHÒNG)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Model\RoomTypeModel;
use Model\HotelModel;
use Model\RoomModel;
use Model\ReviewModel;

class Room extends Controller {
    /**
     * Danh sách phòng và bộ lọc đa tiêu chí
     */
    public function index(): void {
        $roomTypeModel = new RoomTypeModel();
        $hotelModel = new HotelModel();

        $filters = [
            'city'      => $_GET['city'] ?? '',
            'hotel_id'  => $_GET['hotel_id'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'guests'    => $_GET['guests'] ?? '',
            'check_in'  => $_GET['check_in'] ?? '',
            'check_out' => $_GET['check_out'] ?? ''
        ];

        $rooms = $roomTypeModel->getAllWithFilter($filters);
        $hotels = $hotelModel->getAll();

        $this->view('RoomListView', [
            'pageTitle' => 'Danh sách Biệt thự & Phòng nghỉ | Hotel Manager',
            'rooms'     => $rooms,
            'hotels'    => $hotels,
            'filters'   => $filters
        ]);
    }

    /**
     * Trang chi tiết một loại phòng
     */
    public function detail(mixed $id = null): void {
        $id = (int)$id;
        if ($id <= 0) {
            $this->redirect('room');
        }

        $roomTypeModel = new RoomTypeModel();
        $roomModel = new RoomModel();
        $reviewModel = new ReviewModel();

        $room = $roomTypeModel->getById($id);
        if (!$room) {
            $this->redirect('room');
        }

        $images = $roomTypeModel->getImages($id);
        $amenities = $roomTypeModel->getAmenities($id);
        $reviews = $reviewModel->getApprovedByRoomType($id);

        // Ràng buộc: ngày nhận phòng phải > ngày hiện tại, ngày trả phải >= ngày nhận
        $today = date('Y-m-d');
        $checkIn = $_GET['check_in'] ?? '';
        if (empty($checkIn) || $checkIn <= $today) {
            $checkIn = date('Y-m-d', strtotime('+1 day'));
        }
        $checkOut = $_GET['check_out'] ?? '';
        if (empty($checkOut) || $checkOut < $checkIn) {
            $checkOut = date('Y-m-d', strtotime($checkIn . ' + 1 day'));
        }

        $availableCount = $roomModel->countAvailableRooms($id, $checkIn, $checkOut);

        $this->view('RoomDetailView', [
            'pageTitle'      => $room['name'] . ' | Hotel Manager',
            'room'           => $room,
            'images'         => $images,
            'amenities'      => $amenities,
            'reviews'        => $reviews,
            'checkIn'        => $checkIn,
            'checkOut'       => $checkOut,
            'availableCount' => $availableCount
        ]);
    }

    /**
     * API kiểm tra phòng trống theo thời gian thực (AJAX)
     */
    public function check(): void {
        $roomTypeId = (int)($_GET['room_type_id'] ?? 0);
        $checkIn = $_GET['check_in'] ?? '';
        $checkOut = $_GET['check_out'] ?? '';

        if (!$roomTypeId || empty($checkIn) || empty($checkOut)) {
            $this->json(['status' => 'error', 'message' => 'Dữ liệu kiểm tra không hợp lệ'], 400);
        }

        $roomModel = new RoomModel();
        $available = $roomModel->countAvailableRooms($roomTypeId, $checkIn, $checkOut);

        $this->json([
            'status'          => 'success',
            'room_type_id'    => $roomTypeId,
            'available_count' => $available,
            'is_available'    => ($available > 0)
        ]);
    }
}

<?php
// ==============================================================
// CONTROLLER: ADMIN ROOM (QUẢN LÝ PHÒNG GỘP: HẠNG PHÒNG & BUỒNG PHÒNG)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\RoomModel;
use Model\RoomTypeModel;
use Model\HotelModel;

class AdminRoom extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Màn hình Quản lý Phòng tổng hợp: Quản lý 2 Hạng phòng (VIP & Standard) và Danh mục Buồng phòng
     */
    public function index(): void {
        $roomModel = new RoomModel();
        $roomTypeModel = new RoomTypeModel();
        $hotelModel = new HotelModel();

        // 1. Lấy danh sách hạng phòng của Hotel Manager: VIP & Standard
        $roomTypes = $roomTypeModel->getAllWithFilter();

        // 2. Lấy toàn bộ danh sách phòng vật lý
        $rooms = $roomModel->getAllWithDetails();
        $floors = $roomModel->getDistinctFloors();
        $hotel = $hotelModel->getHotelManager();

        $this->view('AdminRoomView', [
            'pageTitle' => 'Quản lý Buồng Phòng | Hotel Manager Admin',
            'roomTypes' => $roomTypes,
            'rooms'     => $rooms,
            'floors'    => $floors,
            'hotel'     => $hotel
        ]);
    }

    /**
     * Xử lý lưu ảnh phòng tải lên (upload file) hoặc sử dụng link URL
     */
    private function processRoomImage(?array $file, string $urlInput, int $roomTypeId): string {
        // 1. Kiểm tra nếu có upload file từ máy tính
        if ($file && !empty($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExtensions)) {
                $uploadDir = __DIR__ . '/../Public/uploads/rooms/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $filename = 'room_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $dest = $uploadDir . $filename;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    return 'Public/uploads/rooms/' . $filename;
                }
            }
        }

        // 2. Sử dụng URL ảnh do quản trị viên nhập
        $urlInput = trim($urlInput);
        if (!empty($urlInput)) {
            return $urlInput;
        }

        // 3. Fallback lấy theo ảnh đại diện chính của hạng phòng
        $roomTypeModel = new RoomTypeModel();
        $typeImages = $roomTypeModel->getImages($roomTypeId);
        if (!empty($typeImages[0]['image_url'])) {
            return $typeImages[0]['image_url'];
        }

        return 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80';
    }

    /**
     * Thêm phòng vật lý mới vào hệ thống Hotel Manager
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $maxGuests = (int)($_POST['max_guests'] ?? 2);
            $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;
            $bedType = trim($_POST['bed_type'] ?? '');
            $sizeM2 = !empty($_POST['size_m2']) ? (int)$_POST['size_m2'] : null;
            $viewDirection = trim($_POST['view_direction'] ?? '');
            $urlImage = trim($_POST['image_url'] ?? '');
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomTypeId <= 0 || empty($roomNumber)) {
                Session::setFlash('error', "Vui lòng chọn hạng phòng (để đánh dấu loại phòng) và nhập số phòng.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            if ($roomModel->isRoomNumberExists($roomNumber)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã tồn tại trong hệ thống Hotel Manager. Vui lòng chọn số khác.");
                $this->redirect('adminRoom');
                return;
            }

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if (!in_array($status, $validStatuses)) {
                $status = 'available';
            }

            $imageUrl = $this->processRoomImage($_FILES['image_file'] ?? null, $urlImage, $roomTypeId);

            $roomModel->create([
                ':room_type_id'   => $roomTypeId,
                ':room_number'    => $roomNumber,
                ':floor'          => max(1, $floor),
                ':max_guests'     => max(1, $maxGuests),
                ':price'          => $price,
                ':image_url'      => $imageUrl,
                ':bed_type'       => $bedType ?: null,
                ':size_m2'        => $sizeM2,
                ':view_direction' => $viewDirection ?: null,
                ':status'         => $status,
                ':notes'          => $notes
            ]);
            Session::setFlash('success', "Đã thêm mới phòng {$roomNumber} với đầy đủ thông số tùy chỉnh.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Chỉnh sửa thông tin phòng vật lý (Số phòng, hạng phòng, tầng, số người, giá, ảnh, view, giường, ghi chú)
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $maxGuests = (int)($_POST['max_guests'] ?? 2);
            $price = !empty($_POST['price']) ? (float)$_POST['price'] : null;
            $bedType = trim($_POST['bed_type'] ?? '');
            $sizeM2 = !empty($_POST['size_m2']) ? (int)$_POST['size_m2'] : null;
            $viewDirection = trim($_POST['view_direction'] ?? '');
            $urlImage = trim($_POST['image_url'] ?? '');
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomId <= 0 || $roomTypeId <= 0 || empty($roomNumber)) {
                Session::setFlash('error', "Dữ liệu cập nhật phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            $currentRoom = $roomModel->getById($roomId);
            if (!$currentRoom) {
                Session::setFlash('error', "Không tìm thấy phòng cần chỉnh sửa trong hệ thống.");
                $this->redirect('adminRoom');
                return;
            }

            if ($roomModel->isRoomNumberExists($roomNumber, $roomId)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã được sử dụng bởi một phòng khác.");
                $this->redirect('adminRoom');
                return;
            }

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if (!in_array($status, $validStatuses)) {
                $status = $currentRoom['status'];
            }

            // Xử lý ảnh: nếu có upload mới hoặc dán URL mới thì cập nhật, nếu không thì giữ nguyên
            if (!empty($_FILES['image_file']['tmp_name'])) {
                $imageUrl = $this->processRoomImage($_FILES['image_file'], '', $roomTypeId);
            } elseif (!empty($urlImage)) {
                $imageUrl = $urlImage;
            } else {
                $imageUrl = $currentRoom['image_url'] ?? '';
            }

            $roomModel->update($roomId, [
                'room_type_id'   => $roomTypeId,
                'room_number'    => $roomNumber,
                'floor'          => max(1, $floor),
                'max_guests'     => max(1, $maxGuests),
                'price'          => $price,
                'image_url'      => $imageUrl,
                'bed_type'       => $bedType ?: null,
                'size_m2'        => $sizeM2,
                'view_direction' => $viewDirection ?: null,
                'status'         => $status,
                'notes'          => $notes
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin phòng {$roomNumber} thành công.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Xóa phòng vật lý khỏi hệ thống (Có kiểm tra an toàn ràng buộc đơn đặt)
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);

            if ($roomId <= 0) {
                Session::setFlash('error', "Mã phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel = new RoomModel();
            $room = $roomModel->getById($roomId);
            if (!$room) {
                Session::setFlash('error', "Phòng không tồn tại hoặc đã bị xóa trước đó.");
                $this->redirect('adminRoom');
                return;
            }

            // Kiểm tra an toàn: Không cho xóa nếu đang gắn với đơn đặt phòng chưa hủy
            if ($roomModel->hasActiveBookings($roomId)) {
                Session::setFlash('error', "Không thể xóa phòng {$room['room_number']} vì đang có lịch đặt phòng chưa hoàn tất. Vui lòng chuyển trạng thái phòng sang 'Bảo trì' thay vì xóa.");
                $this->redirect('adminRoom');
                return;
            }

            $roomModel->delete($roomId);
            Session::setFlash('success', "Đã xóa phòng {$room['room_number']} khỏi hệ thống.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Thêm mới một Hạng phòng (Phân loại phòng cho khách sạn Hotel Manager)
     */
    public function store_type(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $basePrice = (float)($_POST['base_price'] ?? 0);
            $bedType = trim($_POST['bed_type'] ?? '1 King Bed');
            $viewDirection = trim($_POST['view_direction'] ?? 'Ocean View');
            $sizeM2 = (int)($_POST['size_m2'] ?? 40);

            if (empty($name) || $basePrice <= 0) {
                Session::setFlash('error', "Tên hạng phòng và giá cơ bản không được để trống.");
                $this->redirect('adminRoom');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $roomTypeModel->create([
                'hotel_id'          => 1,
                'name'              => $name,
                'base_price'        => $basePrice,
                'bed_type'          => $bedType,
                'view_direction'    => $viewDirection,
                'size_m2'           => $sizeM2,
                'capacity_adults'   => 2,
                'capacity_children' => 1,
                'status'            => 'active'
            ]);

            Session::setFlash('success', "Đã thêm hạng phòng \"{$name}\" vào hệ thống Hotel Manager.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Xóa hạng phòng (Chỉ cho phép nếu không có buồng phòng vật lý nào đang sử dụng)
     */
    public function delete_type(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                Session::setFlash('error', "Mã hạng phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            if ($roomTypeModel->hasPhysicalRooms($id)) {
                Session::setFlash('error', "Không thể xóa hạng phòng này vì đang có buồng phòng vật lý đang được gán. Vui lòng chuyển hạng cho các phòng trước khi xóa.");
                $this->redirect('adminRoom');
                return;
            }

            $roomTypeModel->delete($id);
            Session::setFlash('success', "Đã xóa hạng phòng khỏi hệ thống.");
        }
        $this->redirect('adminRoom');
    }
}

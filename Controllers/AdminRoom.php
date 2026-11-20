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
    private RoomModel $roomModel;
    private RoomTypeModel $roomTypeModel;
    private HotelModel $hotelModel;

    public function __construct() {
        $this->requireStaffOrAdmin();
        $this->roomModel = $this->model('RoomModel');
        $this->roomTypeModel = $this->model('RoomTypeModel');
        $this->hotelModel = $this->model('HotelModel');
    }

    /**
     * Màn hình Quản lý Phòng: Quản lý buồng phòng và phân loại hạng phòng
     */
    public function index(): void {
        // 1. Lấy danh sách hạng phòng của Hotel Manager: VIP & Standard
        $roomTypes = $this->roomTypeModel->getAllWithFilter();

        // 2. Lấy toàn bộ danh sách phòng vật lý
        $rooms = $this->roomModel->getAllWithDetails();
        $floors = $this->roomModel->getDistinctFloors();
        $hotel = $this->hotelModel->getHotelManager();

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
        $typeImages = $this->roomTypeModel->getImages($roomTypeId);
        if (!empty($typeImages[0]['image_url'])) {
            return $typeImages[0]['image_url'];
        }

        return 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80';
    }

    /**
     * Thêm phòng mới vào hệ thống Hotel Manager kèm cấu hình 3 mức giá (Giờ, Ngày, Đêm)
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $maxGuests = (int)($_POST['max_guests'] ?? 2);
            
            // Cấu hình 3 mức giá linh hoạt
            $pricePerHour = !empty($_POST['price_per_hour']) ? (float)$_POST['price_per_hour'] : 100000.00;
            $pricePerDay = !empty($_POST['price_per_day']) ? (float)$_POST['price_per_day'] : (!empty($_POST['price']) ? (float)$_POST['price'] : 1000000.00);
            $priceOvernight = !empty($_POST['price_overnight']) ? (float)$_POST['price_overnight'] : 600000.00;

            $bedType = trim($_POST['bed_type'] ?? '');
            $sizeM2 = !empty($_POST['size_m2']) ? (int)$_POST['size_m2'] : null;
            $viewDirection = trim($_POST['view_direction'] ?? '');
            $urlImage = trim($_POST['image_url'] ?? '');
            $status = $_POST['status'] ?? 'available';
            $notes = trim($_POST['notes'] ?? '');

            if ($roomTypeId <= 0 || empty($roomNumber)) {
                Session::setFlash('error', "Vui lòng chọn hạng phòng (để đánh dấu phân loại) và nhập số phòng.");
                $this->redirect('adminRoom');
                return;
            }

            if ($this->roomModel->isRoomNumberExists($roomNumber)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã tồn tại trong hệ thống Hotel Manager. Vui lòng chọn số khác.");
                $this->redirect('adminRoom');
                return;
            }

            // Tự động sinh tên phòng nếu để trống
            if (empty($name)) {
                $typeName = ($roomTypeId == 1) ? 'VIP' : 'Tiêu Chuẩn';
                $name = "Phòng {$typeName} {$roomNumber}";
            }

            $validStatuses = ['available', 'occupied', 'cleaning', 'maintenance'];
            if (!in_array($status, $validStatuses)) {
                $status = 'available';
            }

            $imageUrl = $this->processRoomImage($_FILES['image_file'] ?? null, $urlImage, $roomTypeId);

            $this->roomModel->create([
                ':name'            => $name,
                ':room_type_id'    => $roomTypeId,
                ':room_number'     => $roomNumber,
                ':floor'           => max(1, $floor),
                ':max_guests'      => max(1, $maxGuests),
                ':price'           => $pricePerDay,
                ':price_per_hour'  => $pricePerHour,
                ':price_per_day'   => $pricePerDay,
                ':price_overnight' => $priceOvernight,
                ':image_url'       => $imageUrl,
                ':bed_type'        => $bedType ?: null,
                ':size_m2'         => $sizeM2,
                ':view_direction'  => $viewDirection ?: null,
                ':status'          => $status,
                ':notes'           => $notes
            ]);
            Session::setFlash('success', "Đã thêm mới phòng {$name} ({$roomNumber}) với đầy đủ cấu hình giá theo giờ, qua đêm và cả ngày.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Chỉnh sửa thông tin phòng (Tên phòng, số phòng, hạng phòng, 3 mức giá, tầng, số người, ảnh, view, giường, ghi chú)
     */
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomId = (int)($_POST['room_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $roomNumber = trim($_POST['room_number'] ?? '');
            $floor = (int)($_POST['floor'] ?? 1);
            $maxGuests = (int)($_POST['max_guests'] ?? 2);
            
            // Cấu hình 3 mức giá linh hoạt
            $pricePerHour = !empty($_POST['price_per_hour']) ? (float)$_POST['price_per_hour'] : 100000.00;
            $pricePerDay = !empty($_POST['price_per_day']) ? (float)$_POST['price_per_day'] : (!empty($_POST['price']) ? (float)$_POST['price'] : 1000000.00);
            $priceOvernight = !empty($_POST['price_overnight']) ? (float)$_POST['price_overnight'] : 600000.00;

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

            $currentRoom = $this->roomModel->getById($roomId);
            if (!$currentRoom) {
                Session::setFlash('error', "Không tìm thấy phòng cần chỉnh sửa trong hệ thống.");
                $this->redirect('adminRoom');
                return;
            }

            if ($this->roomModel->isRoomNumberExists($roomNumber, $roomId)) {
                Session::setFlash('error', "Số phòng \"{$roomNumber}\" đã được sử dụng bởi một phòng khác.");
                $this->redirect('adminRoom');
                return;
            }

            if (empty($name)) {
                $typeName = ($roomTypeId == 1) ? 'VIP' : 'Tiêu Chuẩn';
                $name = "Phòng {$typeName} {$roomNumber}";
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

            $this->roomModel->update($roomId, [
                'name'            => $name,
                'room_type_id'    => $roomTypeId,
                'room_number'     => $roomNumber,
                'floor'           => max(1, $floor),
                'max_guests'      => max(1, $maxGuests),
                'price'           => $pricePerDay,
                'price_per_hour'  => $pricePerHour,
                'price_per_day'   => $pricePerDay,
                'price_overnight' => $priceOvernight,
                'image_url'       => $imageUrl,
                'bed_type'        => $bedType ?: null,
                'size_m2'         => $sizeM2,
                'view_direction'  => $viewDirection ?: null,
                'status'          => $status,
                'notes'           => $notes
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin phòng {$name} ({$roomNumber}) thành công.");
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

            $room = $this->roomModel->getById($roomId);
            if (!$room) {
                Session::setFlash('error', "Phòng không tồn tại hoặc đã bị xóa trước đó.");
                $this->redirect('adminRoom');
                return;
            }

            // Kiểm tra an toàn: Không cho xóa nếu đang gắn với đơn đặt phòng chưa hủy
            if ($this->roomModel->hasActiveBookings($roomId)) {
                Session::setFlash('error', "Không thể xóa phòng {$room['room_number']} vì đang có lịch đặt phòng chưa hoàn tất. Vui lòng chuyển trạng thái phòng sang 'Bảo trì' thay vì xóa.");
                $this->redirect('adminRoom');
                return;
            }

            $this->roomModel->delete($roomId);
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

            $this->roomTypeModel->create([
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

            if ($this->roomTypeModel->hasPhysicalRooms($id)) {
                Session::setFlash('error', "Không thể xóa hạng phòng này vì đang có buồng phòng vật lý đang được gán. Vui lòng chuyển hạng cho các phòng trước khi xóa.");
                $this->redirect('adminRoom');
                return;
            }

            $this->roomTypeModel->delete($id);
            Session::setFlash('success', "Đã xóa hạng phòng khỏi hệ thống.");
        }
        $this->redirect('adminRoom');
    }
}

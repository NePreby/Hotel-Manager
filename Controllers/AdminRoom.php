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

        // 1. Lấy đúng 2 hạng phòng của Hotel Manager: VIP & Standard
        $roomTypes = $roomTypeModel->getAllWithFilter();

        // Lấy album ảnh của từng hạng phòng phục vụ modal gallery
        $imagesByRoomType = [];
        foreach ($roomTypes as $rt) {
            $imagesByRoomType[$rt['id']] = $roomTypeModel->getImages($rt['id']);
        }

        // 2. Lấy toàn bộ danh sách phòng vật lý
        $rooms = $roomModel->getAllWithDetails();
        $floors = $roomModel->getDistinctFloors();
        $hotel = $hotelModel->getHotelManager();

        $this->view('AdminRoomView', [
            'pageTitle'        => 'Quản lý Phòng (VIP & Standard) | Hotel Manager Admin',
            'roomTypes'        => $roomTypes,
            'imagesByRoomType' => $imagesByRoomType,
            'rooms'            => $rooms,
            'floors'           => $floors,
            'hotel'            => $hotel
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
     * Cập nhật thông số Hạng phòng (Giá/đêm, Loại giường, Diện tích, Mô tả cho VIP hoặc Standard)
     */
    public function update_type(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $basePrice = (float)($_POST['base_price'] ?? 0);
            $sizeM2 = (int)($_POST['size_m2'] ?? 40);
            $bedType = trim($_POST['bed_type'] ?? '1 King Bed');
            $capacityAdults = (int)($_POST['capacity_adults'] ?? 2);
            $capacityChildren = (int)($_POST['capacity_children'] ?? 1);
            $viewDirection = trim($_POST['view_direction'] ?? 'Ocean View');
            $description = trim($_POST['description'] ?? '');
            $primaryImage = trim($_POST['primary_image'] ?? '');

            if ($id <= 0 || empty($name) || $basePrice <= 0) {
                Session::setFlash('error', "Dữ liệu cập nhật hạng phòng không hợp lệ.");
                $this->redirect('adminRoom');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $roomTypeModel->update($id, [
                'name'              => $name,
                'description'       => $description,
                'base_price'        => $basePrice,
                'capacity_adults'   => max(1, $capacityAdults),
                'capacity_children' => max(0, $capacityChildren),
                'bed_type'          => $bedType,
                'size_m2'           => max(15, $sizeM2),
                'view_direction'    => $viewDirection,
                'status'            => 'active',
                'primary_image'     => $primaryImage
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin hạng phòng {$name} thành công.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Thêm ảnh vào thư viện của hạng phòng (VIP hoặc Standard)
     */
    public function add_image(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $imageUrl = trim($_POST['image_url'] ?? '');
            $isPrimary = !empty($_POST['is_primary']);

            if ($roomTypeId <= 0 || empty($imageUrl)) {
                Session::setFlash('error', "Đường dẫn ảnh không được để trống.");
                $this->redirect('adminRoom');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $roomTypeModel->addImage($roomTypeId, $imageUrl, $isPrimary, 'Ảnh buồng phòng');
            Session::setFlash('success', "Đã thêm ảnh vào bộ sưu tập phòng thành công.");
        }
        $this->redirect('adminRoom');
    }

    /**
     * Xóa ảnh khỏi thư viện
     */
    public function delete_image(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imageId = (int)($_POST['image_id'] ?? 0);
            if ($imageId > 0) {
                $roomTypeModel = new RoomTypeModel();
                $roomTypeModel->deleteImage($imageId);
                Session::setFlash('success', "Đã xóa ảnh khỏi thư viện thành công.");
            }
        }
        $this->redirect('adminRoom');
    }

    /**
     * Đặt ảnh làm ảnh đại diện chính (Primary Thumbnail)
     */
    public function set_primary_image(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $imageId = (int)($_POST['image_id'] ?? 0);
            if ($roomTypeId > 0 && $imageId > 0) {
                $roomTypeModel = new RoomTypeModel();
                $roomTypeModel->setPrimaryImage($roomTypeId, $imageId);
                Session::setFlash('success', "Đã đổi ảnh đại diện chính của hạng phòng.");
            }
        }
        $this->redirect('adminRoom');
    }
}

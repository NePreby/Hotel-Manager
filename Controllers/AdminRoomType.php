<?php
// ==============================================================
// CONTROLLER: ADMIN ROOM TYPE (QUẢN LÝ HẠNG PHÒNG & THƯ VIỆN ẢNH)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\RoomTypeModel;
use Model\HotelModel;

class AdminRoomType extends Controller {
    public function __construct() {
        $this->requireStaffOrAdmin();
    }

    /**
     * Danh sách tất cả các hạng phòng của Hotel Manager
     */
    public function index(): void {
        $roomTypeModel = new RoomTypeModel();
        $hotelModel = new HotelModel();

        // Lấy toàn bộ hạng phòng (kể cả active và inactive)
        $sql = "SELECT rt.*, 
                       COALESCE(img.image_url, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800') AS primary_image,
                       (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.id) AS total_physical_rooms,
                       (SELECT COUNT(*) FROM room_images ri WHERE ri.room_type_id = rt.id) AS total_images
                FROM room_types rt
                LEFT JOIN room_images img ON rt.id = img.room_type_id AND img.is_primary = 1
                ORDER BY rt.base_price ASC";
        $roomTypes = \Core\DB::fetchAll($sql);

        // Lấy danh sách ảnh cho từng loại phòng phục vụ modal gallery
        $imagesByRoomType = [];
        foreach ($roomTypes as $rt) {
            $imagesByRoomType[$rt['id']] = $roomTypeModel->getImages($rt['id']);
        }

        $hotel = $hotelModel->getHotelManager();

        $this->view('AdminRoomTypeView', [
            'pageTitle'         => 'Quản lý Hạng phòng & Thư viện Ảnh | Hotel Manager Admin',
            'roomTypes'         => $roomTypes,
            'imagesByRoomType'  => $imagesByRoomType,
            'hotel'             => $hotel
        ]);
    }

    /**
     * Thêm hạng phòng mới cho Hotel Manager
     */
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $basePrice = (float)($_POST['base_price'] ?? 0);
            $sizeM2 = (int)($_POST['size_m2'] ?? 40);
            $bedType = trim($_POST['bed_type'] ?? '1 King Bed');
            $capacityAdults = (int)($_POST['capacity_adults'] ?? 2);
            $capacityChildren = (int)($_POST['capacity_children'] ?? 1);
            $viewDirection = trim($_POST['view_direction'] ?? 'Ocean View');
            $description = trim($_POST['description'] ?? '');
            $status = $_POST['status'] ?? 'active';
            $primaryImage = trim($_POST['primary_image'] ?? '');

            if (empty($name) || $basePrice <= 0) {
                Session::setFlash('error', "Vui lòng nhập tên hạng phòng và giá phòng hợp lệ.");
                $this->redirect('adminRoomType');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $newId = $roomTypeModel->create([
                'hotel_id'          => 1, // Khách sạn Hotel Manager duy nhất
                'name'              => $name,
                'description'       => $description,
                'base_price'        => $basePrice,
                'capacity_adults'   => max(1, $capacityAdults),
                'capacity_children' => max(0, $capacityChildren),
                'bed_type'          => $bedType,
                'size_m2'           => max(15, $sizeM2),
                'view_direction'    => $viewDirection,
                'status'            => in_array($status, ['active', 'inactive']) ? $status : 'active',
                'primary_image'     => !empty($primaryImage) ? $primaryImage : 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800'
            ]);

            Session::setFlash('success', "Đã thêm hạng phòng \"{$name}\" thành công vào hệ thống Hotel Manager.");
        }
        $this->redirect('adminRoomType');
    }

    /**
     * Cập nhật thông tin hạng phòng
     */
    public function update(): void {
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
            $status = $_POST['status'] ?? 'active';
            $primaryImage = trim($_POST['primary_image'] ?? '');

            if ($id <= 0 || empty($name) || $basePrice <= 0) {
                Session::setFlash('error', "Dữ liệu cập nhật hạng phòng không hợp lệ.");
                $this->redirect('adminRoomType');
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
                'status'            => in_array($status, ['active', 'inactive']) ? $status : 'active',
                'primary_image'     => $primaryImage
            ]);

            Session::setFlash('success', "Đã cập nhật thông tin hạng phòng \"{$name}\" thành công.");
        }
        $this->redirect('adminRoomType');
    }

    /**
     * Xóa hạng phòng
     */
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                Session::setFlash('error', "Mã hạng phòng không hợp lệ.");
                $this->redirect('adminRoomType');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $roomType = $roomTypeModel->getById($id);
            if (!$roomType) {
                Session::setFlash('error', "Hạng phòng không tồn tại hoặc đã bị xóa.");
                $this->redirect('adminRoomType');
                return;
            }

            // Kiểm tra an toàn: Nếu đang có phòng vật lý thuộc hạng phòng này thì không cho xóa
            if ($roomTypeModel->hasPhysicalRooms($id)) {
                Session::setFlash('error', "Không thể xóa hạng phòng \"{$roomType['name']}\" vì đang có buồng phòng vật lý gắn với hạng phòng này. Hãy xóa hoặc chuyển các buồng phòng trước, hoặc đổi trạng thái hạng phòng sang 'Tạm ngưng'.");
                $this->redirect('adminRoomType');
                return;
            }

            $roomTypeModel->delete($id);
            Session::setFlash('success', "Đã xóa hạng phòng \"{$roomType['name']}\" khỏi hệ thống.");
        }
        $this->redirect('adminRoomType');
    }

    /**
     * Thêm ảnh vào thư viện của hạng phòng
     */
    public function add_image(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
            $imageUrl = trim($_POST['image_url'] ?? '');
            $caption = trim($_POST['caption'] ?? '');
            $isPrimary = !empty($_POST['is_primary']);

            if ($roomTypeId <= 0 || empty($imageUrl)) {
                Session::setFlash('error', "Đường dẫn ảnh (URL) không được để trống.");
                $this->redirect('adminRoomType');
                return;
            }

            $roomTypeModel = new RoomTypeModel();
            $roomTypeModel->addImage($roomTypeId, $imageUrl, $isPrimary, $caption);
            Session::setFlash('success', "Đã thêm ảnh mới vào bộ sưu tập của hạng phòng.");
        }
        $this->redirect('adminRoomType');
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
        $this->redirect('adminRoomType');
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
                Session::setFlash('success', "Đã cập nhật ảnh đại diện chính của hạng phòng.");
            }
        }
        $this->redirect('adminRoomType');
    }
}

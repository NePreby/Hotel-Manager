<?php
// ==============================================================
// MODEL: ROOM TYPE (QUẢN LÝ LOẠI PHÒNG, GIÁ VÀ HÌNH ẢNH)
// ==============================================================

namespace Model;

use Core\DB;

class RoomTypeModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Lấy danh sách loại phòng kèm hình ảnh đại diện và bộ lọc đa tiêu chí (dành cho Hotel Manager)
     */
    public function getAllWithFilter(array $filters = []): array {
        $sql = "SELECT rt.*, h.name AS hotel_name, h.city AS hotel_city,
                       COALESCE(img.image_url, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800') AS primary_image,
                       (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.id AND r.status = 'available') AS available_rooms_count,
                       (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.id) AS total_physical_rooms
                FROM room_types rt
                INNER JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN room_images img ON rt.id = img.room_type_id AND img.is_primary = 1
                WHERE 1=1";
        $params = [];

        // Lọc theo trạng thái
        if (isset($filters['status'])) {
            $sql .= " AND rt.status = :status";
            $params[':status'] = $filters['status'];
        } else {
            $sql .= " AND rt.status = 'active'";
        }

        // Tìm kiếm theo từ khóa tên hoặc mô tả hạng phòng
        if (!empty($filters['keyword'])) {
            $sql .= " AND (rt.name LIKE :kw OR rt.description LIKE :kw OR rt.bed_type LIKE :kw OR rt.view_direction LIKE :kw)";
            $params[':kw'] = '%' . $filters['keyword'] . '%';
        }

        // Lọc theo Loại giường
        if (!empty($filters['bed_type'])) {
            $sql .= " AND rt.bed_type LIKE :bed_type";
            $params[':bed_type'] = '%' . $filters['bed_type'] . '%';
        }

        // Lọc theo Hướng phòng
        if (!empty($filters['view_direction'])) {
            $sql .= " AND rt.view_direction LIKE :view_dir";
            $params[':view_dir'] = '%' . $filters['view_direction'] . '%';
        }

        // Lọc theo Giá tối đa
        if (!empty($filters['max_price'])) {
            $sql .= " AND rt.base_price <= :max_price";
            $params[':max_price'] = (float)$filters['max_price'];
        }

        // Lọc theo Sức chứa (người lớn)
        if (!empty($filters['guests'])) {
            $sql .= " AND rt.capacity_adults >= :guests";
            $params[':guests'] = (int)$filters['guests'];
        }

        $sql .= " ORDER BY rt.base_price ASC";
        return DB::fetchAll($sql, $params);
    }

    /**
     * Lấy chi tiết 1 loại phòng theo ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT rt.*, h.name AS hotel_name, h.address AS hotel_address, h.city AS hotel_city, h.phone AS hotel_phone
                FROM room_types rt
                INNER JOIN hotels h ON rt.hotel_id = h.id
                WHERE rt.id = :id LIMIT 1";
        return DB::fetchOne($sql, [':id' => $id]);
    }

    /**
     * Lấy toàn bộ album ảnh của một loại phòng
     */
    public function getImages(int $roomTypeId): array {
        $sql = "SELECT * FROM room_images WHERE room_type_id = :id ORDER BY is_primary DESC, id ASC";
        return DB::fetchAll($sql, [':id' => $roomTypeId]);
    }

    /**
     * Lấy danh sách tiện nghi được gán cho loại phòng
     */
    public function getAmenities(int $roomTypeId): array {
        $sql = "SELECT a.* FROM amenities a
                INNER JOIN room_type_amenities rta ON a.id = rta.amenity_id
                WHERE rta.room_type_id = :id
                ORDER BY a.name ASC";
        return DB::fetchAll($sql, [':id' => $roomTypeId]);
    }

    /**
     * Tạo mới một loại phòng (Mặc định gắn vào Hotel ID 1)
     */
    public function create(array $data): int {
        $sql = "INSERT INTO room_types (hotel_id, name, description, base_price, capacity_adults, capacity_children, bed_type, size_m2, view_direction, status) 
                VALUES (:hotel_id, :name, :description, :base_price, :capacity_adults, :capacity_children, :bed_type, :size_m2, :view_direction, :status)";
        
        $params = [
            ':hotel_id'          => $data['hotel_id'] ?? 1,
            ':name'              => $data['name'],
            ':description'       => $data['description'] ?? '',
            ':base_price'        => (float)($data['base_price'] ?? 0),
            ':capacity_adults'   => (int)($data['capacity_adults'] ?? 2),
            ':capacity_children' => (int)($data['capacity_children'] ?? 1),
            ':bed_type'          => $data['bed_type'] ?? '1 King Bed',
            ':size_m2'           => (int)($data['size_m2'] ?? 40),
            ':view_direction'    => $data['view_direction'] ?? 'Ocean View',
            ':status'            => $data['status'] ?? 'active'
        ];

        DB::execute($sql, $params);
        $newId = (int)DB::lastInsertId();

        // Nếu có ảnh đại diện ban đầu thì thêm vào bảng room_images
        if (!empty($data['primary_image'])) {
            $this->addImage($newId, $data['primary_image'], true, 'Ảnh đại diện chính');
        }

        return $newId;
    }

    /**
     * Cập nhật thông tin loại phòng
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE room_types 
                SET name = :name, 
                    description = :description, 
                    base_price = :base_price, 
                    capacity_adults = :capacity_adults, 
                    capacity_children = :capacity_children, 
                    bed_type = :bed_type, 
                    size_m2 = :size_m2, 
                    view_direction = :view_direction,
                    status = :status
                WHERE id = :id";
        
        $params = [
            ':id'                => $id,
            ':name'              => $data['name'],
            ':description'       => $data['description'] ?? '',
            ':base_price'        => (float)$data['base_price'],
            ':capacity_adults'   => (int)$data['capacity_adults'],
            ':capacity_children' => (int)$data['capacity_children'],
            ':bed_type'          => $data['bed_type'],
            ':size_m2'           => (int)$data['size_m2'],
            ':view_direction'    => $data['view_direction'],
            ':status'            => $data['status'] ?? 'active'
        ];

        $res = DB::execute($sql, $params);

        // Cập nhật ảnh đại diện nếu có truyền vào
        if (!empty($data['primary_image'])) {
            $existingPrimary = DB::fetchOne("SELECT id FROM room_images WHERE room_type_id = :id AND is_primary = 1", [':id' => $id]);
            if ($existingPrimary) {
                DB::execute("UPDATE room_images SET image_url = :url WHERE id = :img_id", [
                    ':url'    => $data['primary_image'],
                    ':img_id' => $existingPrimary['id']
                ]);
            } else {
                $this->addImage($id, $data['primary_image'], true, 'Ảnh đại diện chính');
            }
        }

        return $res >= 0;
    }

    /**
     * Xóa loại phòng (nếu chưa có phòng vật lý nào đang gắn)
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM room_types WHERE id = :id";
        return DB::execute($sql, [':id' => $id]) > 0;
    }

    /**
     * Kiểm tra xem hạng phòng có đang có phòng vật lý nào không
     */
    public function hasPhysicalRooms(int $roomTypeId): bool {
        $sql = "SELECT COUNT(*) AS cnt FROM rooms WHERE room_type_id = :id";
        $row = DB::fetchOne($sql, [':id' => $roomTypeId]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    /**
     * Thêm ảnh vào thư viện ảnh của hạng phòng
     */
    public function addImage(int $roomTypeId, string $imageUrl, bool $isPrimary = false, string $caption = ''): int {
        if ($isPrimary) {
            // Đặt tất cả ảnh cũ thành không phải primary
            DB::execute("UPDATE room_images SET is_primary = 0 WHERE room_type_id = :type_id", [':type_id' => $roomTypeId]);
        }
        $sql = "INSERT INTO room_images (room_type_id, image_url, is_primary, caption) 
                VALUES (:room_type_id, :image_url, :is_primary, :caption)";
        DB::execute($sql, [
            ':room_type_id' => $roomTypeId,
            ':image_url'    => $imageUrl,
            ':is_primary'   => $isPrimary ? 1 : 0,
            ':caption'      => $caption
        ]);
        return (int)DB::lastInsertId();
    }

    /**
     * Xóa 1 ảnh khỏi thư viện
     */
    public function deleteImage(int $imageId): bool {
        return DB::execute("DELETE FROM room_images WHERE id = :id", [':id' => $imageId]) > 0;
    }

    /**
     * Đặt 1 ảnh làm ảnh đại diện chính (Primary Thumbnail)
     */
    public function setPrimaryImage(int $roomTypeId, int $imageId): bool {
        DB::execute("UPDATE room_images SET is_primary = 0 WHERE room_type_id = :type_id", [':type_id' => $roomTypeId]);
        return DB::execute("UPDATE room_images SET is_primary = 1 WHERE id = :id AND room_type_id = :type_id", [
            ':id'      => $imageId,
            ':type_id' => $roomTypeId
        ]) > 0;
    }
}

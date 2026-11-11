<?php
// ==============================================================
// MODEL: ROOM TYPE (QUẢN LÝ LOẠI PHÒNG, GIÁ VÀ HÌNH ẢNH)
// ==============================================================

namespace Model;

use Core\DB;

class RoomTypeModel {
    /**
     * Lấy danh sách loại phòng kèm hình ảnh đại diện và bộ lọc đa tiêu chí
     */
    public function getAllWithFilter(array $filters = []): array {
        $sql = "SELECT rt.*, h.name AS hotel_name, h.city AS hotel_city,
                       COALESCE(img.image_url, 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800') AS primary_image,
                       (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.id AND r.status = 'available') AS available_rooms_count
                FROM room_types rt
                INNER JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN room_images img ON rt.id = img.room_type_id AND img.is_primary = 1
                WHERE rt.status = 'active'";
        $params = [];

        // Lọc theo Khách sạn cụ thể (nếu đã chọn khách sạn cụ thể thì ưu tiên theo khách sạn đó)
        if (!empty($filters['hotel_id'])) {
            $sql .= " AND rt.hotel_id = :hotel_id";
            $params[':hotel_id'] = (int)$filters['hotel_id'];
        } elseif (!empty($filters['city'])) {
            // Hỗ trợ tìm kiếm thông minh theo Tỉnh thành, Tên điểm đến du lịch, Địa chỉ hoặc Tên loại phòng
            $sql .= " AND (h.city LIKE :city OR h.name LIKE :city_name OR h.address LIKE :city_addr OR rt.name LIKE :rt_name)";
            $params[':city'] = '%' . $filters['city'] . '%';
            $params[':city_name'] = '%' . $filters['city'] . '%';
            $params[':city_addr'] = '%' . $filters['city'] . '%';
            $params[':rt_name'] = '%' . $filters['city'] . '%';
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
     * Lấy chi tiết 1 loại phòng theo ID kèm tên khách sạn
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
     * Tạo mới một loại phòng
     */
    public function create(array $data): int {
        $sql = "INSERT INTO room_types (hotel_id, name, description, base_price, capacity_adults, capacity_children, bed_type, size_m2, view_direction) 
                VALUES (:hotel_id, :name, :description, :base_price, :capacity_adults, :capacity_children, :bed_type, :size_m2, :view_direction)";
        DB::execute($sql, $data);
        return (int)DB::lastInsertId();
    }

    /**
     * Cập nhật thông tin loại phòng
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE room_types SET name = :name, description = :description, base_price = :base_price, 
                capacity_adults = :capacity_adults, capacity_children = :capacity_children, 
                bed_type = :bed_type, size_m2 = :size_m2, view_direction = :view_direction
                WHERE id = :id";
        $data[':id'] = $id;
        return DB::execute($sql, $data) >= 0;
    }
}

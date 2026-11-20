<?php
// ==============================================================
// MODEL: ROOM (QUẢN LÝ PHÒNG VẬT LÝ, BẢNG GIÁ 3 HÌNH THỨC & KIỂM TRA PHÒNG)
// ==============================================================

namespace Model;

use Core\DB;

class RoomModel extends DB {
    public function __construct() {
        parent::__construct();
    }

    /**
     * Lấy toàn bộ danh sách phòng phục vụ Quản lý Phòng Admin & Sơ đồ buồng phòng
     */
    public function getAllWithDetails(): array {
        $sql = "SELECT r.*, 
                       rt.name AS room_type_name, 
                       rt.base_price AS default_base_price, 
                       h.name AS hotel_name,
                       COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS display_name,
                       COALESCE(r.price_per_day, r.price, rt.base_price) AS effective_price_day,
                       COALESCE(r.price_per_hour, 100000) AS effective_price_hour,
                       COALESCE(r.price_overnight, 600000) AS effective_price_overnight,
                       COALESCE(NULLIF(r.image_url, ''), (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id AND ri.is_primary = 1 LIMIT 1), 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80') AS effective_image,
                       COALESCE(r.max_guests, (rt.capacity_adults + rt.capacity_children)) AS effective_guests,
                       COALESCE(NULLIF(r.bed_type, ''), rt.bed_type) AS effective_bed_type,
                       COALESCE(r.size_m2, rt.size_m2) AS effective_size_m2,
                       COALESCE(NULLIF(r.view_direction, ''), rt.view_direction) AS effective_view_direction
                FROM rooms r
                INNER JOIN room_types rt ON r.room_type_id = rt.id
                INNER JOIN hotels h ON rt.hotel_id = h.id
                ORDER BY r.floor ASC, r.room_number ASC";
        return DB::fetchAll($sql);
    }

    /**
     * Lấy danh sách phòng cho khách hàng ngoài trang chủ / danh sách phòng có bộ lọc
     */
    public function getAllForClient(array $filters = []): array {
        $sql = "SELECT r.*, 
                       rt.name AS room_type_name, 
                       rt.description AS type_description,
                       h.name AS hotel_name,
                       COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS display_name,
                       COALESCE(r.price_per_day, r.price, rt.base_price) AS effective_price_day,
                       COALESCE(r.price_per_hour, 100000) AS effective_price_hour,
                       COALESCE(r.price_overnight, 600000) AS effective_price_overnight,
                       COALESCE(NULLIF(r.image_url, ''), (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id AND ri.is_primary = 1 LIMIT 1), 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80') AS effective_image,
                       COALESCE(r.max_guests, (rt.capacity_adults + rt.capacity_children)) AS effective_guests,
                       COALESCE(NULLIF(r.bed_type, ''), rt.bed_type) AS effective_bed_type,
                       COALESCE(r.size_m2, rt.size_m2) AS effective_size_m2,
                       COALESCE(NULLIF(r.view_direction, ''), rt.view_direction) AS effective_view_direction
                FROM rooms r
                INNER JOIN room_types rt ON r.room_type_id = rt.id
                INNER JOIN hotels h ON rt.hotel_id = h.id
                WHERE r.status != 'maintenance'";

        $params = [];

        // Lọc theo Hạng phòng (VIP / Standard)
        if (!empty($filters['room_type'])) {
            $sql .= " AND (rt.name = :room_type OR r.room_type_id = :room_type_val)";
            $params[':room_type'] = $filters['room_type'];
            $params[':room_type_val'] = ($filters['room_type'] === 'VIP') ? 1 : 2;
        }

        // Lọc theo từ khóa tìm kiếm (Tên phòng, số phòng, view)
        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $sql .= " AND (r.name LIKE :kw1 OR r.room_number LIKE :kw2 OR rt.name LIKE :kw3 OR r.view_direction LIKE :kw4 OR r.room_code LIKE :kw5)";
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
            $params[':kw4'] = $kw;
            $params[':kw5'] = $kw;
        }

        // Lọc theo số lượng khách
        if (!empty($filters['guests'])) {
            $sql .= " AND r.max_guests >= :guests";
            $params[':guests'] = (int)$filters['guests'];
        }

        // Lọc theo khoảng giá tối đa
        if (!empty($filters['max_price'])) {
            $sql .= " AND r.price_per_day <= :max_price";
            $params[':max_price'] = (float)$filters['max_price'];
        }

        // Lọc theo hướng nhìn
        if (!empty($filters['view_direction'])) {
            $sql .= " AND r.view_direction LIKE :view_dir";
            $params[':view_dir'] = '%' . trim($filters['view_direction']) . '%';
        }

        // Lọc theo loại giường
        if (!empty($filters['bed_type'])) {
            $sql .= " AND r.bed_type LIKE :bed_type";
            $params[':bed_type'] = '%' . trim($filters['bed_type']) . '%';
        }

        $sql .= " ORDER BY (CASE WHEN rt.name = 'VIP' THEN 1 ELSE 2 END) ASC, r.floor ASC, r.room_number ASC";
        return DB::fetchAll($sql, $params);
    }

    /**
     * Lấy danh sách phòng theo loại phòng
     */
    public function getByType(int $roomTypeId): array {
        $sql = "SELECT * FROM rooms WHERE room_type_id = :id ORDER BY room_number ASC";
        return DB::fetchAll($sql, [':id' => $roomTypeId]);
    }

    /**
     * Thuật toán kiểm tra số lượng phòng còn trống theo khoảng ngày nhận/trả
     */
    public function countAvailableRooms(int $roomTypeId, string $checkIn, string $checkOut): int {
        $sqlTotal = "SELECT COUNT(*) AS total FROM rooms 
                     WHERE room_type_id = :type_id AND status != 'maintenance'";
        $totalRow = DB::fetchOne($sqlTotal, [':type_id' => $roomTypeId]);
        $totalRooms = (int)($totalRow['total'] ?? 0);

        if ($totalRooms <= 0) return 0;

        $sqlBooked = "SELECT COUNT(*) AS booked 
                      FROM booking_details bd
                      INNER JOIN bookings b ON bd.booking_id = b.id
                      WHERE bd.room_type_id = :type_id
                        AND b.booking_status NOT IN ('cancelled')
                        AND (bd.check_in < :check_out AND bd.check_out > :check_in)";
        $bookedRow = DB::fetchOne($sqlBooked, [
            ':type_id'   => $roomTypeId,
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut
        ]);
        $bookedCount = (int)($bookedRow['booked'] ?? 0);

        return max(0, $totalRooms - $bookedCount);
    }

    /**
     * Kiểm tra phòng cụ thể có trống trong khoảng thời gian hay không
     */
    public function isRoomAvailable(int $roomId, string $checkIn, string $checkOut): bool {
        $sql = "SELECT COUNT(*) AS cnt 
                FROM booking_details bd
                INNER JOIN bookings b ON bd.booking_id = b.id
                WHERE bd.room_id = :room_id
                  AND b.booking_status NOT IN ('cancelled')
                  AND (bd.check_in < :check_out AND bd.check_out > :check_in)";
        $row = DB::fetchOne($sql, [
            ':room_id'   => $roomId,
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut
        ]);
        return ((int)($row['cnt'] ?? 0)) === 0;
    }

    /**
     * Tìm 1 phòng vật lý trống để gán cho đơn đặt phòng
     */
    public function findAvailableRoomToAssign(int $roomTypeId, string $checkIn, string $checkOut): ?int {
        $sql = "SELECT r.id FROM rooms r
                WHERE r.room_type_id = :type_id 
                  AND r.status = 'available'
                  AND r.id NOT IN (
                      SELECT bd.room_id FROM booking_details bd
                      INNER JOIN bookings b ON bd.booking_id = b.id
                      WHERE bd.room_id IS NOT NULL
                        AND b.booking_status NOT IN ('cancelled')
                        AND (bd.check_in < :check_out AND bd.check_out > :check_in)
                  )
                LIMIT 1";
        $row = DB::fetchOne($sql, [
            ':type_id'   => $roomTypeId,
            ':check_in'  => $checkIn,
            ':check_out' => $checkOut
        ]);

        return $row ? (int)$row['id'] : null;
    }

    /**
     * Cập nhật trạng thái phòng vật lý (available, occupied, cleaning, maintenance)
     */
    public function updateStatus(int $roomId, string $status): bool {
        $sql = "UPDATE rooms SET status = :status WHERE id = :id";
        return DB::execute($sql, [':status' => $status, ':id' => $roomId]) > 0;
    }

    /**
     * Tạo thêm phòng mới với tên phòng, hạng phòng và cấu hình 3 mức giá
     */
    public function create(array $data): int {
        $sql = "INSERT INTO rooms (name, room_code, room_type_id, room_number, floor, max_guests, price, price_per_hour, price_per_day, price_overnight, image_url, bed_type, size_m2, view_direction, status, notes) 
                VALUES (:name, :room_code, :room_type_id, :room_number, :floor, :max_guests, :price, :price_per_hour, :price_per_day, :price_overnight, :image_url, :bed_type, :size_m2, :view_direction, :status, :notes)";
        DB::execute($sql, $data);
        return (int)DB::lastInsertId();
    }

    /**
     * Lấy chi tiết một phòng theo ID kèm tên phòng, hạng phòng và cấu hình 3 mức giá
     */
    public function getById(int $id): ?array {
        $sql = "SELECT r.*, 
                       rt.name AS room_type_name, 
                       rt.hotel_id, 
                       rt.base_price AS default_base_price,
                       h.name AS hotel_name,
                       h.address AS hotel_address,
                       COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS display_name,
                       COALESCE(r.price_per_day, r.price, rt.base_price) AS effective_price_day,
                       COALESCE(r.price_per_hour, 100000) AS effective_price_hour,
                       COALESCE(r.price_overnight, 600000) AS effective_price_overnight,
                       COALESCE(NULLIF(r.image_url, ''), (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id AND ri.is_primary = 1 LIMIT 1), 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&auto=format&fit=crop&q=80') AS effective_image,
                       COALESCE(r.max_guests, (rt.capacity_adults + rt.capacity_children)) AS effective_guests,
                       COALESCE(NULLIF(r.bed_type, ''), rt.bed_type) AS effective_bed_type,
                       COALESCE(r.size_m2, rt.size_m2) AS effective_size_m2,
                       COALESCE(NULLIF(r.view_direction, ''), rt.view_direction) AS effective_view_direction
                FROM rooms r
                INNER JOIN room_types rt ON r.room_type_id = rt.id
                INNER JOIN hotels h ON rt.hotel_id = h.id
                WHERE r.id = :id";
        $row = DB::fetchOne($sql, [':id' => $id]);
        return $row ?: null;
    }

    /**
     * Kiểm tra số phòng đã tồn tại trong hệ thống chưa (tránh trùng số phòng)
     */
    public function isRoomCodeExists(string $roomCode, int $excludeId = 0): bool {
        $sql = "SELECT COUNT(*) AS cnt FROM rooms WHERE room_code = :room_code AND id != :exclude_id";
        $row = DB::fetchOne($sql, [
            ':room_code'  => $roomCode,
            ':exclude_id' => $excludeId
        ]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    public function isRoomNumberExists(string $roomNumber, int $excludeId = 0): bool {
        $sql = "SELECT COUNT(*) AS cnt FROM rooms WHERE room_number = :room_number AND id != :exclude_id";
        $row = DB::fetchOne($sql, [
            ':room_number' => $roomNumber,
            ':exclude_id'  => $excludeId
        ]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    /**
     * Cập nhật thông tin phòng (Tên phòng, số phòng, hạng phòng, 3 mức giá, tầng, số người, ảnh, giường, diện tích, view, trạng thái, ghi chú)
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE rooms 
                SET name            = :name,
                    room_code       = :room_code,
                    room_type_id    = :room_type_id,
                    room_number     = :room_number,
                    floor           = :floor,
                    max_guests      = :max_guests,
                    price           = :price,
                    price_per_hour  = :price_per_hour,
                    price_per_day   = :price_per_day,
                    price_overnight = :price_overnight,
                    image_url       = :image_url,
                    bed_type        = :bed_type,
                    size_m2         = :size_m2,
                    view_direction  = :view_direction,
                    status          = :status,
                    notes           = :notes
                WHERE id = :id";
        $params = [
            ':id'              => $id,
            ':name'            => !empty($data['name']) ? $data['name'] : null,
            ':room_code'       => !empty($data['room_code']) ? $data['room_code'] : null,
            ':room_type_id'    => (int)$data['room_type_id'],
            ':room_number'     => $data['room_number'],
            ':floor'           => (int)$data['floor'],
            ':max_guests'      => (int)($data['max_guests'] ?? 2),
            ':price'           => !empty($data['price_per_day']) ? (float)$data['price_per_day'] : (!empty($data['price']) ? (float)$data['price'] : 1000000.00),
            ':price_per_hour'  => !empty($data['price_per_hour']) ? (float)$data['price_per_hour'] : 100000.00,
            ':price_per_day'   => !empty($data['price_per_day']) ? (float)$data['price_per_day'] : 1000000.00,
            ':price_overnight' => !empty($data['price_overnight']) ? (float)$data['price_overnight'] : 600000.00,
            ':image_url'       => !empty($data['image_url']) ? $data['image_url'] : null,
            ':bed_type'        => !empty($data['bed_type']) ? $data['bed_type'] : null,
            ':size_m2'         => !empty($data['size_m2']) ? (int)$data['size_m2'] : null,
            ':view_direction'  => !empty($data['view_direction']) ? $data['view_direction'] : null,
            ':status'          => $data['status'],
            ':notes'           => $data['notes'] ?? ''
        ];
        return DB::execute($sql, $params) > 0;
    }

    /**
     * Xóa phòng vật lý khỏi cơ sở dữ liệu
     */
    public function delete(int $id): bool {
        $sql = "DELETE FROM rooms WHERE id = :id";
        return DB::execute($sql, [':id' => $id]) > 0;
    }

    /**
     * Kiểm tra xem phòng có đang gắn với đơn đặt phòng nào đang hoạt động (không tính cancelled)
     */
    public function hasActiveBookings(int $roomId): bool {
        $sql = "SELECT COUNT(*) AS cnt 
                FROM booking_details bd
                INNER JOIN bookings b ON bd.booking_id = b.id
                WHERE bd.room_id = :room_id 
                  AND b.booking_status NOT IN ('cancelled')";
        $row = DB::fetchOne($sql, [':room_id' => $roomId]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    /**
     * Thống kê số lượng phòng theo từng trạng thái phục vụ Quản lý Buồng phòng (Housekeeping)
     */
    public function getStatusStats(): array {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) AS available,
                    SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) AS occupied,
                    SUM(CASE WHEN status = 'cleaning' THEN 1 ELSE 0 END) AS cleaning,
                    SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) AS maintenance
                FROM rooms";
        $row = DB::fetchOne($sql);
        return [
            'total'       => (int)($row['total'] ?? 0),
            'available'   => (int)($row['available'] ?? 0),
            'occupied'    => (int)($row['occupied'] ?? 0),
            'cleaning'    => (int)($row['cleaning'] ?? 0),
            'maintenance' => (int)($row['maintenance'] ?? 0)
        ];
    }

    /**
     * Lấy danh sách các tầng có phòng trong khách sạn
     */
    public function getDistinctFloors(): array {
        $sql = "SELECT DISTINCT floor FROM rooms ORDER BY floor ASC";
        $rows = DB::fetchAll($sql);
        return array_column($rows, 'floor');
    }
}

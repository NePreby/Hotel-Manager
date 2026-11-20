<?php
// ==============================================================
// MODEL: ROOM (QUẢN LÝ PHÒNG VẬT LÝ & THUẬT TOÁN KIỂM TRA PHÒNG TRỐNG)
// ==============================================================

namespace Model;

use Core\DB;

class RoomModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Lấy toàn bộ danh sách phòng vật lý phục vụ sơ đồ buồng phòng & quản lý phòng
     */
    public function getAllWithDetails(): array {
        $sql = "SELECT r.*, 
                       rt.name AS room_type_name, 
                       rt.base_price, 
                       h.name AS hotel_name,
                       COALESCE(r.price, rt.base_price) AS effective_price,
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
     * Lấy danh sách phòng theo loại phòng
     */
    public function getByType(int $roomTypeId): array {
        $sql = "SELECT * FROM rooms WHERE room_type_id = :id ORDER BY room_number ASC";
        return DB::fetchAll($sql, [':id' => $roomTypeId]);
    }

    /**
     * Thuật toán kiểm tra số lượng phòng còn trống theo khoảng ngày nhận/trả
     * Tránh tình trạng trùng lịch (Overbooking)
     */
    public function countAvailableRooms(int $roomTypeId, string $checkIn, string $checkOut): int {
        // 1. Tổng số phòng vật lý của loại phòng này đang ở trạng thái sẵn sàng đón khách
        $sqlTotal = "SELECT COUNT(*) AS total FROM rooms 
                     WHERE room_type_id = :type_id AND status != 'maintenance'";
        $totalRow = DB::fetchOne($sqlTotal, [':type_id' => $roomTypeId]);
        $totalRooms = (int)($totalRow['total'] ?? 0);

        if ($totalRooms <= 0) return 0;

        // 2. Đếm số phòng đã có khách đặt trùng khoảng thời gian (không tính đơn đã hủy)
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

        // Số phòng trống = Tổng phòng khả dụng - Số phòng đã đặt
        return max(0, $totalRooms - $bookedCount);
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
     * Tạo thêm phòng vật lý mới với đầy đủ thông số tùy chỉnh riêng của phòng
     */
    public function create(array $data): int {
        $sql = "INSERT INTO rooms (room_type_id, room_number, floor, max_guests, price, image_url, bed_type, size_m2, view_direction, status, notes) 
                VALUES (:room_type_id, :room_number, :floor, :max_guests, :price, :image_url, :bed_type, :size_m2, :view_direction, :status, :notes)";
        DB::execute($sql, $data);
        return (int)DB::lastInsertId();
    }

    /**
     * Lấy chi tiết một phòng vật lý theo ID kèm thông tin loại phòng và khách sạn
     */
    public function getById(int $id): ?array {
        $sql = "SELECT r.*, 
                       rt.name AS room_type_name, 
                       rt.hotel_id, 
                       rt.base_price AS default_base_price,
                       h.name AS hotel_name,
                       COALESCE(r.price, rt.base_price) AS effective_price,
                       COALESCE(NULLIF(r.image_url, ''), (SELECT ri.image_url FROM room_images ri WHERE ri.room_type_id = rt.id AND ri.is_primary = 1 LIMIT 1)) AS effective_image,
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
    public function isRoomNumberExists(string $roomNumber, int $excludeId = 0): bool {
        $sql = "SELECT COUNT(*) AS cnt FROM rooms WHERE room_number = :room_number AND id != :exclude_id";
        $row = DB::fetchOne($sql, [
            ':room_number' => $roomNumber,
            ':exclude_id'  => $excludeId
        ]);
        return ((int)($row['cnt'] ?? 0)) > 0;
    }

    /**
     * Cập nhật thông tin phòng vật lý (số phòng, loại phòng, tầng, số người, giá, ảnh, giường, diện tích, view, trạng thái, ghi chú)
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE rooms 
                SET room_type_id   = :room_type_id,
                    room_number    = :room_number,
                    floor          = :floor,
                    max_guests     = :max_guests,
                    price          = :price,
                    image_url      = :image_url,
                    bed_type       = :bed_type,
                    size_m2        = :size_m2,
                    view_direction = :view_direction,
                    status         = :status,
                    notes          = :notes
                WHERE id = :id";
        $params = [
            ':id'             => $id,
            ':room_type_id'   => (int)$data['room_type_id'],
            ':room_number'    => $data['room_number'],
            ':floor'          => (int)$data['floor'],
            ':max_guests'     => (int)($data['max_guests'] ?? 2),
            ':price'          => !empty($data['price']) ? (float)$data['price'] : null,
            ':image_url'      => !empty($data['image_url']) ? $data['image_url'] : null,
            ':bed_type'       => !empty($data['bed_type']) ? $data['bed_type'] : null,
            ':size_m2'        => !empty($data['size_m2']) ? (int)$data['size_m2'] : null,
            ':view_direction' => !empty($data['view_direction']) ? $data['view_direction'] : null,
            ':status'         => $data['status'],
            ':notes'          => $data['notes'] ?? ''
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

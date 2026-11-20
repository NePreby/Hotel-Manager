<?php
// ==============================================================
// MODEL: AMENITY (QUẢN LÝ TIỆN NGHI VÀ DỊCH VỤ BUỒNG PHÒNG)
// ==============================================================

namespace Model;

use Core\DB;

class AmenityModel extends DB {
    public function __construct() {
        parent::__construct();
    }

    /**
     * Lấy toàn bộ danh mục tiện nghi
     */
    public function getAll(): array {
        $sql = "SELECT * FROM amenities ORDER BY category ASC, name ASC";
        return DB::fetchAll($sql);
    }

    /**
     * Đồng bộ hóa danh sách tiện nghi cho loại phòng
     */
    public function syncRoomAmenities(int $roomTypeId, array $amenityIds): bool {
        DB::beginTransaction();
        try {
            // Xóa tiện nghi cũ
            DB::execute("DELETE FROM room_type_amenities WHERE room_type_id = :id", [':id' => $roomTypeId]);
            
            // Thêm tiện nghi mới
            $sqlInsert = "INSERT INTO room_type_amenities (room_type_id, amenity_id) VALUES (:rt_id, :am_id)";
            foreach ($amenityIds as $amId) {
                DB::execute($sqlInsert, [':rt_id' => $roomTypeId, ':am_id' => (int)$amId]);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->lastError = $e->getMessage();
            return false;
        }
    }
}

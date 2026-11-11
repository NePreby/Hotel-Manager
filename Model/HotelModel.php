<?php
// ==============================================================
// MODEL: HOTEL (QUẢN LÝ KHÁCH SẠN & KHU NGHỈ DƯỠNG)
// ==============================================================

namespace Model;

use Core\DB;

class HotelModel {
    /**
     * Lấy toàn bộ danh sách khách sạn đang hoạt động
     */
    public function getAll(): array {
        $sql = "SELECT * FROM hotels WHERE status = 'active' ORDER BY id ASC";
        return DB::fetchAll($sql);
    }

    /**
     * Lấy thông tin chi tiết khách sạn theo ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT * FROM hotels WHERE id = :id LIMIT 1";
        return DB::fetchOne($sql, [':id' => $id]);
    }

    /**
     * Cập nhật thông tin khách sạn
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE hotels SET name = :name, address = :address, city = :city, 
                phone = :phone, email = :email, description = :description, thumbnail = :thumbnail 
                WHERE id = :id";
        $data[':id'] = $id;
        return DB::execute($sql, $data) >= 0;
    }
}

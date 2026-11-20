<?php
// ==============================================================
// MODEL: HOTEL (QUẢN LÝ KHÁCH SẠN HOTEL MANAGER)
// ==============================================================

namespace Model;

use Core\DB;

class HotelModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Lấy thông tin khách sạn Hotel Manager (Khách sạn chính ID 1)
     */
    public function getHotelManager(): ?array {
        $sql = "SELECT * FROM hotels WHERE id = 1 LIMIT 1";
        $row = DB::fetchOne($sql);
        if (!$row) {
            $sqlAny = "SELECT * FROM hotels ORDER BY id ASC LIMIT 1";
            $row = DB::fetchOne($sqlAny);
        }
        return $row ?: null;
    }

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
     * Cập nhật thông tin khách sạn Hotel Manager
     */
    public function update(int $id, array $data): bool {
        $sql = "UPDATE hotels SET 
                    name = :name, 
                    address = :address, 
                    city = :city, 
                    phone = :phone, 
                    email = :email, 
                    description = :description, 
                    thumbnail = :thumbnail,
                    star_rating = :star_rating
                WHERE id = :id";
        
        $params = [
            ':id'          => $id,
            ':name'        => $data['name'],
            ':address'     => $data['address'],
            ':city'        => $data['city'] ?? 'Đà Nẵng',
            ':phone'       => $data['phone'] ?? '',
            ':email'       => $data['email'] ?? '',
            ':description' => $data['description'] ?? '',
            ':thumbnail'   => $data['thumbnail'] ?? '',
            ':star_rating' => (int)($data['star_rating'] ?? 5)
        ];

        return DB::execute($sql, $params) >= 0;
    }
}

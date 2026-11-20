<?php
// ==============================================================
// MODEL: REVIEW (ĐÁNH GIÁ TRẢI NGHIỆM LƯU TRÚ VÀ KIỂM DUYỆT)
// ==============================================================

namespace Model;

use Core\DB;

class ReviewModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Lấy các đánh giá đã được duyệt của một loại phòng
     */
    public function getApprovedByRoomType(int $roomTypeId): array {
        $sql = "SELECT r.*, u.full_name AS user_name, u.avatar AS user_avatar, u.membership_tier 
                FROM reviews r
                LEFT JOIN users u ON r.user_id = u.id
                WHERE r.room_type_id = :type_id AND r.status = 'approved'
                ORDER BY r.id DESC";
        return DB::fetchAll($sql, [':type_id' => $roomTypeId]);
    }

    /**
     * Khách hàng gửi đánh giá mới sau khi hoàn thành kỳ nghỉ
     */
    public function createReview(array $data): int {
        $sql = "INSERT INTO reviews (booking_id, user_id, room_type_id, rating, title, comment, status) 
                VALUES (:booking_id, :user_id, :room_type_id, :rating, :title, :comment, 'approved')";
        DB::execute($sql, [
            ':booking_id'    => $data['booking_id'],
            ':user_id'       => $data['user_id'] ?? null,
            ':room_type_id'  => $data['room_type_id'],
            ':rating'        => $data['rating'],
            ':title'         => $data['title'] ?? '',
            ':comment'       => $data['comment']
        ]);
        return (int)DB::lastInsertId();
    }

    /**
     * Lấy toàn bộ danh sách đánh giá cho Quản trị viên kiểm duyệt
     */
    public function getAllForAdmin(): array {
        $sql = "SELECT r.*, u.full_name AS user_name, rt.name AS room_type_name, b.booking_code 
                FROM reviews r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN room_types rt ON r.room_type_id = rt.id
                LEFT JOIN bookings b ON r.booking_id = b.id
                ORDER BY r.id DESC";
        return DB::fetchAll($sql);
    }

    /**
     * Cập nhật trạng thái hiển thị/ẩn đánh giá
     */
    public function updateStatus(int $id, string $status): bool {
        $sql = "UPDATE reviews SET status = :status WHERE id = :id";
        return DB::execute($sql, [':status' => $status, ':id' => $id]) > 0;
    }
}

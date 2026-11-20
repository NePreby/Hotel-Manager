<?php
// ==============================================================
// MODEL: BOOKING (QUẢN LÝ ĐẶT PHÒNG, TRẠNG THÁI & HỦY ĐƠN)
// ==============================================================

namespace Model;

use Core\DB;

class BookingModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Tạo mới một đơn đặt phòng kèm chi tiết ngày nhận/trả phòng trong Transaction
     */
    public function createBooking(array $booking, array $detail): ?array {
        DB::beginTransaction();
        try {
            // 1. Thêm bản ghi vào bảng bookings
            $sqlBooking = "INSERT INTO bookings (booking_code, user_id, customer_name, customer_email, 
                                                 customer_phone, total_amount, payment_status, booking_status, 
                                                 special_requests, payment_method, booking_type, rental_hours, 
                                                 check_in_time, check_out_time)
                           VALUES (:booking_code, :user_id, :customer_name, :customer_email, 
                                   :customer_phone, :total_amount, :payment_status, :booking_status, 
                                   :special_requests, :payment_method, :booking_type, :rental_hours, 
                                   :check_in_time, :check_out_time)";
            DB::execute($sqlBooking, [
                ':booking_code'     => $booking['booking_code'],
                ':user_id'          => $booking['user_id'] ?? null,
                ':customer_name'    => $booking['customer_name'],
                ':customer_email'   => $booking['customer_email'],
                ':customer_phone'   => $booking['customer_phone'],
                ':total_amount'     => $booking['total_amount'],
                ':payment_status'   => $booking['payment_status'] ?? 'unpaid',
                ':booking_status'   => $booking['booking_status'] ?? 'pending',
                ':special_requests' => $booking['special_requests'] ?? null,
                ':payment_method'   => $booking['payment_method'] ?? 'vnpay',
                ':booking_type'     => $booking['booking_type'] ?? 'daily',
                ':rental_hours'     => $booking['rental_hours'] ?? null,
                ':check_in_time'    => $booking['check_in_time'] ?? null,
                ':check_out_time'   => $booking['check_out_time'] ?? null
            ]);
            $bookingId = (int)DB::lastInsertId();

            // 2. Xác định phòng vật lý được gán
            $assignedRoomId = !empty($detail['room_id']) ? (int)$detail['room_id'] : null;
            if (!$assignedRoomId) {
                $roomModel = new RoomModel();
                $assignedRoomId = $roomModel->findAvailableRoomToAssign(
                    $detail['room_type_id'], 
                    $detail['check_in'], 
                    $detail['check_out']
                );
            }

            // 3. Thêm bản ghi vào bảng booking_details
            $sqlDetail = "INSERT INTO booking_details (booking_id, room_type_id, room_id, check_in, check_out, 
                                                      price_per_night, nights, booking_type, rental_hours, subtotal)
                          VALUES (:booking_id, :room_type_id, :room_id, :check_in, :check_out, 
                                  :price_per_night, :nights, :booking_type, :rental_hours, :subtotal)";
            DB::execute($sqlDetail, [
                ':booking_id'       => $bookingId,
                ':room_type_id'     => $detail['room_type_id'],
                ':room_id'          => $assignedRoomId,
                ':check_in'         => $detail['check_in'],
                ':check_out'        => $detail['check_out'],
                ':price_per_night'  => $detail['price_per_night'],
                ':nights'           => $detail['nights'] ?? 1,
                ':booking_type'     => $booking['booking_type'] ?? 'daily',
                ':rental_hours'     => $booking['rental_hours'] ?? null,
                ':subtotal'         => $detail['subtotal']
            ]);

            DB::commit();
            return $this->getById($bookingId);
        } catch (\Exception $e) {
            DB::rollBack();
            error_log("Lỗi tạo đơn đặt phòng: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Lấy thông tin đơn đặt phòng theo ID
     */
    public function getById(int $id): ?array {
        $sql = "SELECT b.*, bd.room_type_id, bd.room_id, bd.check_in, bd.check_out, bd.price_per_night, bd.nights,
                       bd.booking_type AS detail_booking_type, bd.rental_hours AS detail_rental_hours,
                       rt.name AS room_type_name, h.name AS hotel_name, h.address AS hotel_address,
                       r.room_number, COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS room_name
                FROM bookings b
                LEFT JOIN booking_details bd ON b.id = bd.booking_id
                LEFT JOIN room_types rt ON bd.room_type_id = rt.id
                LEFT JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN rooms r ON bd.room_id = r.id
                WHERE b.id = :id LIMIT 1";
        return DB::fetchOne($sql, [':id' => $id]);
    }

    /**
     * Lấy đơn đặt phòng theo Mã đơn (ví dụ: AURA-89231)
     */
    public function getByCode(string $code): ?array {
        $sql = "SELECT b.*, bd.room_type_id, bd.room_id, bd.check_in, bd.check_out, bd.price_per_night, bd.nights,
                       bd.booking_type AS detail_booking_type, bd.rental_hours AS detail_rental_hours,
                       rt.name AS room_type_name, h.name AS hotel_name, h.address AS hotel_address,
                       r.room_number, COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS room_name
                FROM bookings b
                LEFT JOIN booking_details bd ON b.id = bd.booking_id
                LEFT JOIN room_types rt ON bd.room_type_id = rt.id
                LEFT JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN rooms r ON bd.room_id = r.id
                WHERE b.booking_code = :code LIMIT 1";
        return DB::fetchOne($sql, [':code' => $code]);
    }

    /**
     * Lấy lịch sử các chuyến đi của người dùng
     */
    public function getByUserId(int $userId): array {
        $sql = "SELECT b.*, bd.check_in, bd.check_out, bd.nights, rt.name AS room_type_name, 
                       h.name AS hotel_name, r.room_number, COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS room_name,
                       (SELECT rev.id FROM reviews rev WHERE rev.booking_id = b.id LIMIT 1) AS review_id
                FROM bookings b
                LEFT JOIN booking_details bd ON b.id = bd.booking_id
                LEFT JOIN room_types rt ON bd.room_type_id = rt.id
                LEFT JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN rooms r ON bd.room_id = r.id
                WHERE b.user_id = :user_id
                ORDER BY b.id DESC";
        return DB::fetchAll($sql, [':user_id' => $userId]);
    }

    /**
     * Lấy danh sách toàn bộ đơn đặt phòng cho Quản trị viên
     */
    public function getAllForAdmin(?string $status = null): array {
        $sql = "SELECT b.*, bd.check_in, bd.check_out, bd.nights, rt.name AS room_type_name, 
                       h.name AS hotel_name, r.room_number, COALESCE(NULLIF(r.name, ''), CONCAT('Phòng ', rt.name, ' ', r.room_number)) AS room_name
                FROM bookings b
                LEFT JOIN booking_details bd ON b.id = bd.booking_id
                LEFT JOIN room_types rt ON bd.room_type_id = rt.id
                LEFT JOIN hotels h ON rt.hotel_id = h.id
                LEFT JOIN rooms r ON bd.room_id = r.id";
        $params = [];
        if ($status) {
            $sql .= " WHERE b.booking_status = :status";
            $params[':status'] = $status;
        }
        $sql .= " ORDER BY b.id DESC";
        return DB::fetchAll($sql, $params);
    }

    /**
     * Cập nhật trạng thái đơn đặt phòng
     */
    public function updateBookingStatus(int $id, string $status): bool {
        $sql = "UPDATE bookings SET booking_status = :status WHERE id = :id";
        return DB::execute($sql, [':status' => $status, ':id' => $id]) > 0;
    }

    /**
     * Cập nhật trạng thái thanh toán (unpaid, paid, refunded)
     */
    public function updatePaymentStatus(int $id, string $status): bool {
        $sql = "UPDATE bookings SET payment_status = :status WHERE id = :id";
        return DB::execute($sql, [':status' => $status, ':id' => $id]) > 0;
    }

    /**
     * Xác nhận thanh toán thành công và ghi log giao dịch một cách nguyên tử (Transaction)
     */
    public function confirmPaymentSuccess(
        int $bookingId, 
        string $transactionId, 
        string $bankCode, 
        string $responseCode, 
        float $amount, 
        array $rawResponse = []
    ): bool {
        DB::beginTransaction();
        try {
            // 1. Cập nhật trạng thái đơn đặt phòng
            $sqlBooking = "UPDATE bookings 
                           SET payment_status = 'paid', booking_status = 'confirmed' 
                           WHERE id = :id";
            DB::execute($sqlBooking, [':id' => $bookingId]);

            // 2. Ghi nhật ký thanh toán nếu chưa tồn tại
            $sqlPayment = "INSERT INTO payments (booking_id, payment_method, transaction_id, vnp_txn_ref, 
                                                 vnp_response_code, vnp_bank_code, vnp_card_type, amount, status, raw_response, vnp_pay_date)
                           VALUES (:booking_id, 'vnpay', :transaction_id, :vnp_txn_ref, 
                                   :vnp_response_code, :vnp_bank_code, :vnp_card_type, :amount, 'success', :raw_response, :vnp_pay_date)";
            DB::execute($sqlPayment, [
                ':booking_id'        => $bookingId,
                ':transaction_id'    => $transactionId,
                ':vnp_txn_ref'       => $rawResponse['vnp_TxnRef'] ?? null,
                ':vnp_response_code' => $responseCode,
                ':vnp_bank_code'     => $bankCode,
                ':vnp_card_type'     => $rawResponse['vnp_CardType'] ?? null,
                ':amount'            => $amount,
                ':raw_response'      => json_encode($rawResponse, JSON_UNESCAPED_UNICODE),
                ':vnp_pay_date'      => $rawResponse['vnp_PayDate'] ?? null
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            error_log("Lỗi xác nhận thanh toán đặt phòng: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Gán phòng vật lý cho đơn đặt phòng
     */
    public function assignRoom(int $bookingId, int $roomId): bool {
        $sql = "UPDATE booking_details SET room_id = :room_id WHERE booking_id = :booking_id";
        return DB::execute($sql, [':room_id' => $roomId, ':booking_id' => $bookingId]) >= 0;
    }

    /**
     * Khách hàng hoặc Quản trị viên thực hiện Hủy đặt phòng
     */
    public function cancelBooking(int $id, ?int $userId = null): bool {
        $sql = "UPDATE bookings SET booking_status = 'cancelled' WHERE id = :id";
        $params = [':id' => $id];
        if ($userId) {
            $sql .= " AND user_id = :user_id";
            $params[':user_id'] = $userId;
        }
        return DB::execute($sql, $params) > 0;
    }

    /**
     * Lấy các chỉ số KPI tổng quan cho Dashboard Quản trị
     */
    public function getDashboardStats(): array {
        // Tổng doanh thu đã thanh toán
        $rowRevenue = DB::fetchOne("SELECT COALESCE(SUM(total_amount), 0) AS total_revenue 
                                   FROM bookings WHERE payment_status = 'paid'");
        
        // Tổng số đơn đặt phòng
        $rowCount = DB::fetchOne("SELECT COUNT(*) AS total_bookings FROM bookings");

        // Số phòng đang có khách ở
        $rowOccupied = DB::fetchOne("SELECT COUNT(*) AS occupied_rooms FROM rooms WHERE status = 'occupied'");
        $rowTotalRooms = DB::fetchOne("SELECT COUNT(*) AS total_rooms FROM rooms");

        $totalRooms = (int)($rowTotalRooms['total_rooms'] ?? 0);
        $occupiedRooms = (int)($rowOccupied['occupied_rooms'] ?? 0);
        $occupancyRate = ($totalRooms > 0) ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        return [
            'total_revenue'   => (float)($rowRevenue['total_revenue'] ?? 0),
            'total_bookings'  => (int)($rowCount['total_bookings'] ?? 0),
            'occupied_rooms'  => $occupiedRooms,
            'total_rooms'     => $totalRooms,
            'occupancy_rate'  => $occupancyRate
        ];
    }
}

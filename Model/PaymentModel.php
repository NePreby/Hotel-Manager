<?php
// ==============================================================
// MODEL: PAYMENT (LƯU VẾT GIAO DỊCH VNPAY VÀ BÁO CÁO TÀI CHÍNH)
// ==============================================================

namespace Model;

use Core\DB;

class PaymentModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Ghi nhật ký giao dịch thanh toán vào bảng payments
     */
    public function logPayment(array $data): int {
        $sql = "INSERT INTO payments (booking_id, payment_method, transaction_id, vnp_txn_ref, 
                                      vnp_response_code, vnp_bank_code, vnp_card_type, amount, status, raw_response, vnp_pay_date)
                VALUES (:booking_id, :payment_method, :transaction_id, :vnp_txn_ref, 
                        :vnp_response_code, :vnp_bank_code, :vnp_card_type, :amount, :status, :raw_response, :vnp_pay_date)";
        DB::execute($sql, [
            ':booking_id'        => $data['booking_id'],
            ':payment_method'    => $data['payment_method'] ?? 'vnpay',
            ':transaction_id'    => $data['transaction_id'] ?? null,
            ':vnp_txn_ref'       => $data['vnp_txn_ref'] ?? null,
            ':vnp_response_code' => $data['vnp_response_code'] ?? null,
            ':vnp_bank_code'     => $data['vnp_bank_code'] ?? null,
            ':vnp_card_type'     => $data['vnp_card_type'] ?? null,
            ':amount'            => $data['amount'],
            ':status'            => $data['status'] ?? 'pending',
            ':raw_response'      => $data['raw_response'] ?? null,
            ':vnp_pay_date'      => $data['vnp_pay_date'] ?? null
        ]);
        return (int)DB::lastInsertId();
    }

    /**
     * Lấy nhật ký giao dịch theo booking_id
     */
    public function getByBookingId(int $bookingId): ?array {
        $sql = "SELECT * FROM payments WHERE booking_id = :id ORDER BY id DESC LIMIT 1";
        return DB::fetchOne($sql, [':id' => $bookingId]);
    }

    /**
     * Kiểm tra xem đơn đặt phòng này đã có giao dịch thành công ghi nhận chưa
     */
    public function hasSuccessfulPayment(int $bookingId): bool {
        $sql = "SELECT id FROM payments WHERE booking_id = :id AND status = 'success' LIMIT 1";
        $row = DB::fetchOne($sql, [':id' => $bookingId]);
        return !empty($row);
    }

    /**
     * Lấy giao dịch theo mã giao dịch của VNPay
     */
    public function getByTransactionId(string $transactionId): ?array {
        $sql = "SELECT * FROM payments WHERE transaction_id = :txn LIMIT 1";
        return DB::fetchOne($sql, [':txn' => $transactionId]);
    }

    /**
     * Lấy danh sách giao dịch gần nhất cho Quản trị viên
     */
    public function getRecentPayments(int $limit = 10): array {
        $sql = "SELECT p.*, b.booking_code, b.customer_name 
                FROM payments p
                INNER JOIN bookings b ON p.booking_id = b.id
                ORDER BY p.id DESC LIMIT :limit";
        $db = DB::getConnection();
        if (!$db) return [];
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Thống kê doanh thu theo từng tháng trong năm hiện tại
     */
    public function getMonthlyRevenue(): array {
        $sql = "SELECT MONTH(created_at) AS month, COALESCE(SUM(amount), 0) AS revenue 
                FROM payments 
                WHERE status = 'success' AND YEAR(created_at) = YEAR(CURDATE())
                GROUP BY MONTH(created_at) 
                ORDER BY month ASC";
        return DB::fetchAll($sql);
    }
}

<?php
// ==============================================================
// MODEL: PAYMENT (LƯU VẾT GIAO DỊCH VNPAY VÀ BÁO CÁO TÀI CHÍNH)
// ==============================================================

namespace Model;

use Core\DB;

class PaymentModel {
    /**
     * Ghi nhật ký giao dịch thanh toán vào bảng payments
     */
    public function logPayment(array $data): int {
        $sql = "INSERT INTO payments (booking_id, payment_method, transaction_id, vnp_response_code, 
                                      vnp_bank_code, amount, status, raw_response)
                VALUES (:booking_id, :payment_method, :transaction_id, :vnp_response_code, 
                        :vnp_bank_code, :amount, :status, :raw_response)";
        DB::execute($sql, [
            ':booking_id'        => $data['booking_id'],
            ':payment_method'    => $data['payment_method'] ?? 'vnpay',
            ':transaction_id'    => $data['transaction_id'] ?? null,
            ':vnp_response_code' => $data['vnp_response_code'] ?? null,
            ':vnp_bank_code'     => $data['vnp_bank_code'] ?? null,
            ':amount'            => $data['amount'],
            ':status'            => $data['status'] ?? 'pending',
            ':raw_response'      => $data['raw_response'] ?? null
        ]);
        return (int)DB::lastInsertId();
    }

    /**
     * Kiểm tra đã có log giao dịch với cùng mã giao dịch + trạng thái chưa
     * (chống ghi log trùng khi Return/IPN bị gọi lại)
     */
    public function hasPaymentLog(int $bookingId, string $transactionId, string $status): bool {
        $sql = "SELECT id FROM payments
                WHERE booking_id = :booking_id AND transaction_id = :txn AND status = :status LIMIT 1";
        return DB::fetchOne($sql, [
            ':booking_id' => $bookingId,
            ':txn'        => $transactionId,
            ':status'     => $status
        ]) !== null;
    }

    /**
     * Lấy nhật ký giao dịch theo booking_id
     */
    public function getByBookingId(int $bookingId): ?array {
        $sql = "SELECT * FROM payments WHERE booking_id = :id ORDER BY id DESC LIMIT 1";
        return DB::fetchOne($sql, [':id' => $bookingId]);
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

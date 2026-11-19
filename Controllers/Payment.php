<?php
// ==============================================================
// CONTROLLER: PAYMENT (THANH TOÁN VNPAY SANDBOX & XÁC NHẬN KẾT QUẢ)
// GĐ1 (2026-11-19, nhánh vutoan): thêm IPN, đối chiếu số tiền,
// chống xử lý trùng, check vnp_TransactionStatus, check quyền sở hữu đơn.
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\VNPay;
use Core\Helper;
use Core\Session;
use Model\BookingModel;
use Model\PaymentModel;

class Payment extends Controller {
    /**
     * Tạo URL thanh toán VNPay và chuyển hướng người dùng sang cổng Sandbox
     */
    public function create(mixed $bookingCode = null): void {
        if (!$bookingCode) {
            $this->redirect('room');
        }

        $bookingModel = new BookingModel();
        $booking = $bookingModel->getByCode((string)$bookingCode);

        if (!$booking) {
            Session::setFlash('error', 'Không tìm thấy thông tin đơn đặt phòng.');
            $this->redirect('room');
        }

        // Quyền sở hữu đơn: đơn có user_id thì chỉ chủ đơn (hoặc admin/staff) mới được thanh toán.
        // Đơn khách vãng lai (user_id NULL) thì mã đơn chính là bí mật, cho thanh toán bình thường.
        $ownerId = $booking['user_id'] ? (int)$booking['user_id'] : null;
        if ($ownerId !== null) {
            $user = Session::user();
            if (!$user) {
                Session::setFlash('error', 'Vui lòng đăng nhập để thanh toán đơn đặt phòng này.');
                $this->redirect('auth/login');
            }
            if ((int)$user['id'] !== $ownerId && !Session::isStaffOrAdmin()) {
                Session::setFlash('error', 'Đơn đặt phòng này không thuộc về tài khoản của quý khách.');
                $this->redirect('profile');
            }
        }

        // Đơn tiền mặt đã được xác nhận ngay lúc đặt, không qua VNPay
        if (($booking['payment_method'] ?? 'vnpay') !== 'vnpay') {
            $this->redirect("payment/result?code={$bookingCode}&status=success");
        }

        if ($booking['payment_status'] === 'paid') {
            Session::setFlash('info', 'Đơn đặt phòng này đã được thanh toán thành công.');
            $this->redirect("payment/result?code={$bookingCode}&status=success");
        }

        $orderInfo = "Thanh toán đặt phòng AuraStay - Mã: {$booking['booking_code']}";
        $paymentUrl = VNPay::createPaymentUrl(
            $booking['booking_code'],
            (float)$booking['total_amount'],
            $orderInfo
        );

        // Chuyển hướng sang cổng thanh toán VNPay Sandbox
        header("Location: " . $paymentUrl);
        exit;
    }

    /**
     * Tiếp nhận phản hồi từ cổng VNPay khi khách thanh toán xong (Return URL)
     */
    public function vnpay_return(): void {
        $getData = $_GET;
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        $isValidSignature = VNPay::validateSignature($getData);
        $vnp_ResponseCode = $getData['vnp_ResponseCode'] ?? '';
        $vnp_TransactionStatus = $getData['vnp_TransactionStatus'] ?? '';
        $bookingCode = $getData['vnp_TxnRef'] ?? '';
        $amountRaw = (int)($getData['vnp_Amount'] ?? 0); // VNPay trả số tiền đã nhân 100
        $amount = $amountRaw / 100;
        $transactionId = $getData['vnp_TransactionNo'] ?? ($getData['vnp_TxnRef'] ?? '');
        $bankCode = $getData['vnp_BankCode'] ?? '';

        $booking = $bookingCode ? $bookingModel->getByCode($bookingCode) : null;

        // Chữ ký sai: không tin bất cứ trường nào, không ghi log (tránh bị spam log giả)
        if (!$isValidSignature) {
            $this->view('PaymentResultView', [
                'pageTitle'    => 'Thanh toán Thất bại | AuraStay Hotels & Resorts',
                'isSuccess'    => false,
                'booking'      => $booking,
                'message'      => 'Chữ ký phản hồi không hợp lệ. Vui lòng liên hệ lễ tân để được hỗ trợ.',
                'bookingCode'  => $bookingCode,
                'amount'       => $amount,
                'bankCode'     => $bankCode
            ]);
            return;
        }

        // Đơn đã paid rồi (khách F5 lại trang kết quả, hoặc IPN đã chốt trước):
        // chỉ hiển thị thành công, KHÔNG cập nhật lại và KHÔNG ghi log trùng
        if ($booking && $booking['payment_status'] === 'paid') {
            $this->view('PaymentResultView', [
                'pageTitle'    => 'Thanh toán Thành công | AuraStay Hotels & Resorts',
                'isSuccess'    => true,
                'booking'      => $booking,
                'message'      => VNPay::getResponseMessage('00'),
                'bookingCode'  => $bookingCode,
                'amount'       => (float)$booking['total_amount'],
                'bankCode'     => $bankCode
            ]);
            return;
        }

        // Đối chiếu số tiền (so sánh số nguyên đã nhân 100, tránh sai số float)
        $amountMatches = $booking
            && $amountRaw === (int)round((float)$booking['total_amount'] * 100);

        // Chuẩn VNPay: giao dịch chỉ thành công khi CẢ ResponseCode và TransactionStatus đều '00'
        $isSuccess = $booking && $amountMatches
            && $vnp_ResponseCode === '00' && $vnp_TransactionStatus === '00';

        if ($isSuccess) {
            $this->confirmPaidBooking($bookingModel, $paymentModel, $booking, $getData, $amountRaw, $transactionId, $bankCode);

            $this->view('PaymentResultView', [
                'pageTitle'    => 'Thanh toán Thành công | AuraStay Hotels & Resorts',
                'isSuccess'    => true,
                'booking'      => $booking,
                'message'      => VNPay::getResponseMessage($vnp_ResponseCode),
                'bookingCode'  => $bookingCode,
                'amount'       => $amount,
                'bankCode'     => $bankCode
            ]);
        } else {
            // Thanh toán thất bại / bị hủy / sai số tiền: ghi log 1 lần duy nhất cho mã giao dịch này
            if ($booking) {
                $this->logFailedPayment($paymentModel, $booking, $getData, $amountRaw, $transactionId, $bankCode, $vnp_ResponseCode);
            }

            $message = !$booking
                ? 'Không tìm thấy thông tin đơn đặt phòng.'
                : (!$amountMatches
                    ? 'Số tiền thanh toán không khớp với đơn đặt phòng. Vui lòng liên hệ lễ tân để được hỗ trợ.'
                    : VNPay::getResponseMessage($vnp_ResponseCode ?: '99'));

            $this->view('PaymentResultView', [
                'pageTitle'    => 'Thanh toán Thất bại | AuraStay Hotels & Resorts',
                'isSuccess'    => false,
                'booking'      => $booking,
                'message'      => $message,
                'bookingCode'  => $bookingCode,
                'amount'       => $amount,
                'bankCode'     => $bankCode
            ]);
        }
    }

    /**
     * IPN: VNPay gọi thẳng server để chốt trạng thái (không qua trình duyệt khách).
     * Trả JSON theo chuẩn VNPay — xem KE_HOACH_VNPAY.md mục 3 GĐ1.
     * URL này phải khai báo trên Merchant Portal của VNPay (Config::getVnpIpnUrl()).
     */
    public function vnpay_ipn(): void {
        header('Content-Type: application/json; charset=utf-8');
        $getData = $_GET;
        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        // 97: sai chữ ký
        if (!VNPay::validateSignature($getData)) {
            $this->ipnResponse('97', 'Invalid signature');
        }

        $bookingCode = $getData['vnp_TxnRef'] ?? '';
        $booking = $bookingCode ? $bookingModel->getByCode($bookingCode) : null;

        // 01: không tìm thấy đơn
        if (!$booking) {
            $this->ipnResponse('01', 'Order not found');
        }

        // 02: đơn đã xác nhận rồi (IPN/Return gọi lại) — không xử lý nữa
        if ($booking['payment_status'] === 'paid') {
            $this->ipnResponse('02', 'Order already confirmed');
        }

        // 04: sai số tiền
        $amountRaw = (int)($getData['vnp_Amount'] ?? 0);
        if ($amountRaw !== (int)round((float)$booking['total_amount'] * 100)) {
            $this->ipnResponse('04', 'Invalid amount');
        }

        $vnp_ResponseCode = $getData['vnp_ResponseCode'] ?? '';
        $vnp_TransactionStatus = $getData['vnp_TransactionStatus'] ?? '';
        $transactionId = $getData['vnp_TransactionNo'] ?? ($getData['vnp_TxnRef'] ?? '');
        $bankCode = $getData['vnp_BankCode'] ?? '';

        if ($vnp_ResponseCode === '00' && $vnp_TransactionStatus === '00') {
            $this->confirmPaidBooking($bookingModel, $paymentModel, $booking, $getData, $amountRaw, $transactionId, $bankCode);
            $this->ipnResponse('00', 'Confirm Success');
        }

        // Giao dịch thất bại/hủy nhưng chữ ký + đơn + số tiền đều hợp lệ:
        // ghi log 1 lần rồi trả 00 để VNPay ngừng gọi lại (không còn gì để chốt).
        $this->logFailedPayment($paymentModel, $booking, $getData, $amountRaw, $transactionId, $bankCode, $vnp_ResponseCode);
        $this->ipnResponse('00', 'Confirm Success');
    }

    /**
     * Chốt đơn đã thanh toán: paid + confirmed, ghi log success 1 lần duy nhất.
     */
    private function confirmPaidBooking(BookingModel $bookingModel, PaymentModel $paymentModel, array $booking, array $rawData, int $amountRaw, string $transactionId, string $bankCode): void {
        $bookingId = (int)$booking['id'];
        $bookingModel->updatePaymentStatus($bookingId, 'paid');
        $bookingModel->updateBookingStatus($bookingId, 'confirmed');

        if (!$paymentModel->hasPaymentLog($bookingId, $transactionId, 'success')) {
            $paymentModel->logPayment([
                'booking_id'        => $bookingId,
                'payment_method'    => 'vnpay',
                'transaction_id'    => $transactionId,
                'vnp_response_code' => $rawData['vnp_ResponseCode'] ?? '',
                'vnp_bank_code'     => $bankCode,
                'amount'            => $amountRaw / 100,
                'status'            => 'success',
                'raw_response'      => json_encode($rawData, JSON_UNESCAPED_UNICODE)
            ]);
        }
    }

    /**
     * Ghi log giao dịch thất bại 1 lần duy nhất cho 1 mã giao dịch.
     */
    private function logFailedPayment(PaymentModel $paymentModel, array $booking, array $rawData, int $amountRaw, string $transactionId, string $bankCode, string $responseCode): void {
        $bookingId = (int)$booking['id'];
        if ($paymentModel->hasPaymentLog($bookingId, $transactionId, 'failed')) {
            return;
        }
        $paymentModel->logPayment([
            'booking_id'        => $bookingId,
            'payment_method'    => 'vnpay',
            'transaction_id'    => $transactionId,
            'vnp_response_code' => $responseCode,
            'vnp_bank_code'     => $bankCode,
            'amount'            => $amountRaw / 100,
            'status'            => 'failed',
            'raw_response'      => json_encode($rawData, JSON_UNESCAPED_UNICODE)
        ]);
    }

    /**
     * Trả JSON cho VNPay IPN rồi dừng (không render view).
     */
    private function ipnResponse(string $rspCode, string $message): void {
        echo json_encode(['RspCode' => $rspCode, 'Message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Màn hình thông báo kết quả đặt phòng (dành cho tiền mặt hoặc tra cứu trực tiếp)
     */
    public function result(): void {
        $bookingCode = $_GET['code'] ?? '';
        $status = $_GET['status'] ?? 'success';

        $bookingModel = new BookingModel();
        $booking = $bookingModel->getByCode($bookingCode);

        $this->view('PaymentResultView', [
            'pageTitle'    => 'Xác nhận Đặt phòng | AuraStay',
            'isSuccess'    => ($status === 'success'),
            'booking'      => $booking,
            'message'      => ($status === 'success')
                ? 'Đơn đặt phòng của quý khách đã được ghi nhận trên hệ thống.'
                : 'Đơn đặt phòng chưa được hoàn tất.',
            'bookingCode'  => $bookingCode,
            'amount'       => $booking['total_amount'] ?? 0,
            'bankCode'     => $booking['payment_method'] ?? 'cash'
        ]);
    }
}

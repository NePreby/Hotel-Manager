<?php
// ==============================================================
// CONTROLLER: PAYMENT (THANH TOÁN VNPAY SANDBOX & XÁC NHẬN KẾT QUẢ)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\VNPay;
use Core\Helper;
use Core\Session;
use Model\BookingModel;
use Model\PaymentModel;

class Payment extends Controller {
    private BookingModel $bookingModel;
    private PaymentModel $paymentModel;

    public function __construct() {
        $this->bookingModel = $this->model('BookingModel');
        $this->paymentModel = $this->model('PaymentModel');
    }

    /**
     * Tạo URL thanh toán VNPay và chuyển hướng người dùng sang cổng Sandbox
     */
    public function create(mixed $bookingCode = null): void {
        if (!$bookingCode) {
            $this->redirect('room');
        }

        $booking = $this->bookingModel->getByCode((string)$bookingCode);

        if (!$booking) {
            Session::setFlash('error', 'Không tìm thấy thông tin đơn đặt phòng.');
            $this->redirect('room');
        }

        if ($booking['payment_status'] === 'paid') {
            Session::setFlash('info', 'Đơn đặt phòng này đã được thanh toán thành công.');
            $this->redirect("payment/result?code={$bookingCode}&status=success");
        }

        $bankCode = trim($_POST['bank_code'] ?? ($_GET['bank_code'] ?? ''));
        $orderInfo = "Thanh toan dat phong " . $booking['booking_code'] . " tai Hotel Manager";

        $paymentUrl = VNPay::createPaymentUrl(
            $booking['booking_code'], 
            (float)$booking['total_amount'], 
            $orderInfo,
            !empty($bankCode) ? $bankCode : null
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

        $isValidSignature = VNPay::validateSignature($getData);
        $vnp_ResponseCode = trim($getData['vnp_ResponseCode'] ?? '');
        $bookingCode = trim($getData['vnp_TxnRef'] ?? '');
        $amount = isset($getData['vnp_Amount']) ? ((float)$getData['vnp_Amount'] / 100) : 0;
        $transactionId = trim($getData['vnp_TransactionNo'] ?? ($getData['vnp_TxnRef'] ?? ''));
        $bankCode = trim($getData['vnp_BankCode'] ?? '');
        $payDate = trim($getData['vnp_PayDate'] ?? '');

        $booking = $this->bookingModel->getByCode($bookingCode);

        $isSuccess = false;
        $message = '';

        if ($isValidSignature && $vnp_ResponseCode === '00') {
            // Thanh toán thành công hợp lệ
            $isSuccess = true;
            $message = VNPay::getResponseMessage('00');

            if ($booking) {
                // Kiểm tra tính Idempotency: nếu chưa ghi nhận thì cập nhật giao dịch
                if ($booking['payment_status'] !== 'paid') {
                    $this->bookingModel->confirmPaymentSuccess(
                        (int)$booking['id'],
                        $transactionId,
                        $bankCode,
                        $vnp_ResponseCode,
                        $amount,
                        $getData
                    );
                    // Nạp lại dữ liệu đơn đặt phòng mới nhất
                    $booking = $this->bookingModel->getByCode($bookingCode);
                }
            }
        } elseif ($isValidSignature) {
            // Khách hàng hủy giao dịch hoặc lỗi từ phía ngân hàng
            $isSuccess = false;
            $message = VNPay::getResponseMessage($vnp_ResponseCode ?: '99');

            if ($booking && !$this->paymentModel->hasSuccessfulPayment((int)$booking['id'])) {
                $this->paymentModel->logPayment([
                    'booking_id'        => (int)$booking['id'],
                    'payment_method'    => 'vnpay',
                    'transaction_id'    => $transactionId,
                    'vnp_response_code' => $vnp_ResponseCode,
                    'vnp_bank_code'     => $bankCode,
                    'amount'            => $amount,
                    'status'            => 'failed',
                    'raw_response'      => json_encode($getData, JSON_UNESCAPED_UNICODE)
                ]);
            }
        } else {
            // Chữ ký bảo mật không khớp (có dấu hiệu bị can thiệp)
            $isSuccess = false;
            $message = 'Chữ ký bảo mật không hợp lệ (Dữ liệu phản hồi có dấu hiệu bị can thiệp)!';
        }

        $this->view('PaymentResultView', [
            'pageTitle'       => $isSuccess ? 'Thanh toán Thành công | Hotel Manager' : 'Thanh toán Thất bại | Hotel Manager',
            'isSuccess'       => $isSuccess,
            'booking'         => $booking,
            'message'         => $message,
            'bookingCode'     => $bookingCode,
            'amount'          => $amount,
            'bankCode'        => $bankCode,
            'transactionNo'   => $transactionId,
            'payDate'         => $payDate,
            'responseCode'    => $vnp_ResponseCode
        ]);
    }

    /**
     * Webhook IPN tiếp nhận thông báo ngầm từ máy chủ VNPay (Server-to-Server)
     * URL Webhook: http://<domain>/payment/vnpay_ipn
     */
    public function vnpay_ipn(): void {
        $getData = $_GET;
        $returnData = [];

        // 1. Kiểm tra tính toàn vẹn chữ ký số SHA-512
        $isValidSignature = VNPay::validateSignature($getData);
        if (!$isValidSignature) {
            $returnData['RspCode'] = '97';
            $returnData['Message'] = 'Invalid signature';
            $this->outputJson($returnData);
            return;
        }

        $bookingCode = trim($getData['vnp_TxnRef'] ?? '');
        $vnp_Amount = isset($getData['vnp_Amount']) ? ((float)$getData['vnp_Amount'] / 100) : 0;
        $vnp_ResponseCode = trim($getData['vnp_ResponseCode'] ?? '');
        $vnp_TransactionStatus = trim($getData['vnp_TransactionStatus'] ?? '');
        $transactionId = trim($getData['vnp_TransactionNo'] ?? ($getData['vnp_TxnRef'] ?? ''));
        $bankCode = trim($getData['vnp_BankCode'] ?? '');

        // 2. Tra cứu đơn đặt phòng trong Database
        $booking = $this->bookingModel->getByCode($bookingCode);
        if (!$booking) {
            $returnData['RspCode'] = '01';
            $returnData['Message'] = 'Order not found';
            $this->outputJson($returnData);
            return;
        }

        // 3. Kiểm tra số tiền thanh toán giữa 2 hệ thống
        if ((int)round($booking['total_amount']) !== (int)round($vnp_Amount)) {
            $returnData['RspCode'] = '04';
            $returnData['Message'] = 'Invalid amount';
            $this->outputJson($returnData);
            return;
        }

        // 4. Kiểm tra trạng thái đơn đặt phòng trước khi cập nhật (Chống xử lý lặp lại)
        if ($booking['payment_status'] === 'paid') {
            $returnData['RspCode'] = '02';
            $returnData['Message'] = 'Order already confirmed';
            $this->outputJson($returnData);
            return;
        }

        // 5. Cập nhật kết quả thanh toán vào Database
        try {
            if ($vnp_ResponseCode === '00' && $vnp_TransactionStatus === '00') {
                $this->bookingModel->confirmPaymentSuccess(
                    (int)$booking['id'],
                    $transactionId,
                    $bankCode,
                    $vnp_ResponseCode,
                    $vnp_Amount,
                    $getData
                );
            } else {
                $this->paymentModel->logPayment([
                    'booking_id'        => (int)$booking['id'],
                    'payment_method'    => 'vnpay',
                    'transaction_id'    => $transactionId,
                    'vnp_response_code' => $vnp_ResponseCode,
                    'vnp_bank_code'     => $bankCode,
                    'amount'            => $vnp_Amount,
                    'status'            => 'failed',
                    'raw_response'      => json_encode($getData, JSON_UNESCAPED_UNICODE)
                ]);
            }

            $returnData['RspCode'] = '00';
            $returnData['Message'] = 'Confirm Success';
        } catch (\Exception $e) {
            $returnData['RspCode'] = '99';
            $returnData['Message'] = 'Unknown error: ' . $e->getMessage();
        }

        $this->outputJson($returnData);
    }

    /**
     * Alias hỗ trợ routing chuẩn camelCase
     */
    public function vnpayReturn(): void {
        $this->vnpay_return();
    }

    public function vnpayIpn(): void {
        $this->vnpay_ipn();
    }

    /**
     * Màn hình thông báo kết quả đặt phòng (dành cho tiền mặt hoặc tra cứu trực tiếp)
     */
    public function result(): void {
        $bookingCode = trim($_GET['code'] ?? '');
        $status = trim($_GET['status'] ?? 'success');

        $booking = $this->bookingModel->getByCode($bookingCode);

        $this->view('PaymentResultView', [
            'pageTitle'       => 'Xác nhận Đặt phòng | Hotel Manager',
            'isSuccess'       => ($status === 'success'),
            'booking'         => $booking,
            'message'         => ($status === 'success') 
                ? 'Đơn đặt phòng của quý khách đã được ghi nhận trên hệ thống.' 
                : 'Đơn đặt phòng chưa được hoàn tất.',
            'bookingCode'     => $bookingCode,
            'amount'          => $booking['total_amount'] ?? 0,
            'bankCode'        => $booking['payment_method'] ?? 'cash',
            'transactionNo'   => $bookingCode,
            'payDate'         => date('YmdHis'),
            'responseCode'    => '00'
        ]);
    }

    /**
     * Helper xuất dữ liệu JSON chuẩn cho Webhook IPN
     */
    private function outputJson(array $data): void {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

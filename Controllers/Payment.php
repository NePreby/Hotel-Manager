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
        $bookingCode = $getData['vnp_TxnRef'] ?? '';
        $amount = isset($getData['vnp_Amount']) ? ((float)$getData['vnp_Amount'] / 100) : 0;
        $transactionId = $getData['vnp_TransactionNo'] ?? ($getData['vnp_TxnRef'] ?? '');
        $bankCode = $getData['vnp_BankCode'] ?? '';

        $booking = $bookingModel->getByCode($bookingCode);

        if ($isValidSignature && $vnp_ResponseCode === '00') {
            // Thanh toán thành công hợp lệ
            if ($booking) {
                $bookingModel->updatePaymentStatus((int)$booking['id'], 'paid');
                $bookingModel->updateBookingStatus((int)$booking['id'], 'confirmed');

                $paymentModel->logPayment([
                    'booking_id'        => (int)$booking['id'],
                    'payment_method'    => 'vnpay',
                    'transaction_id'    => $transactionId,
                    'vnp_response_code' => $vnp_ResponseCode,
                    'vnp_bank_code'     => $bankCode,
                    'amount'            => $amount,
                    'status'            => 'success',
                    'raw_response'      => json_encode($getData, JSON_UNESCAPED_UNICODE)
                ]);
            }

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
            // Thanh toán thất bại hoặc bị hủy
            if ($booking) {
                $paymentModel->logPayment([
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

            $this->view('PaymentResultView', [
                'pageTitle'    => 'Thanh toán Thất bại | AuraStay Hotels & Resorts',
                'isSuccess'    => false,
                'booking'      => $booking,
                'message'      => VNPay::getResponseMessage($vnp_ResponseCode ?: '99'),
                'bookingCode'  => $bookingCode,
                'amount'       => $amount,
                'bankCode'     => $bankCode
            ]);
        }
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

<?php
// ==============================================================
// CORE VNPAY: TÍCH HỢP CỔNG THANH TOÁN VNPAY SANDBOX (HMAC-SHA512)
// ==============================================================

namespace Core;

class VNPay {
    /**
     * Tạo đường dẫn thanh toán trực tuyến chuyển hướng sang cổng VNPay
     */
    public static function createPaymentUrl(
        string $bookingCode, 
        float $amount, 
        string $orderInfo, 
        ?string $bankCode = null,
        ?string $customReturnUrl = null
    ): string {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $vnp_Url = Config::VNP_URL;
        $vnp_Returnurl = $customReturnUrl ?: Config::getVnpReturnUrl();
        $vnp_TmnCode = Config::VNP_TMN_CODE;
        $vnp_HashSecret = Config::VNP_HASH_SECRET;

        $startTime = date("YmdHis");
        $expireTime = date('YmdHis', strtotime('+15 minutes', strtotime($startTime)));

        $vnp_TxnRef = $bookingCode; // Mã đơn hàng (duy nhất)
        $vnp_OrderInfo = $orderInfo;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = (int)round($amount * 100); // VNPay yêu cầu nhân 100 theo đơn vị đồng
        $vnp_Locale = 'vn';
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $inputData = [
            "vnp_Version"        => "2.1.0",
            "vnp_TmnCode"        => $vnp_TmnCode,
            "vnp_Amount"         => $vnp_Amount,
            "vnp_Command"        => "pay",
            "vnp_CreateDate"     => $startTime,
            "vnp_CurrCode"       => "VND",
            "vnp_IpAddr"         => $vnp_IpAddr,
            "vnp_Locale"         => $vnp_Locale,
            "vnp_OrderInfo"      => $vnp_OrderInfo,
            "vnp_OrderType"      => $vnp_OrderType,
            "vnp_ReturnUrl"      => $vnp_Returnurl,
            "vnp_TxnRef"         => $vnp_TxnRef,
            "vnp_ExpireDate"     => $expireTime
        ];

        if (!empty($bankCode)) {
            $inputData['vnp_BankCode'] = trim($bankCode);
        }

        // Sắp xếp các tham số theo thứ tự alphabet (quy chuẩn VNPay)
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode((string)$value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode((string)$value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode((string)$value) . '&';
        }

        // Sinh mã băm HMAC-SHA512
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url = $vnp_Url . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

        return $vnp_Url;
    }

    /**
     * Xác thực tính toàn vẹn chữ ký số phản hồi từ VNPay (Return URL & IPN)
     * Chỉ lấy các tham số có tiền tố "vnp_" để loại trừ "url" từ bộ điều hướng MVC Rewrite
     */
    public static function validateSignature(array $getData): bool {
        $vnp_SecureHash = $getData['vnp_SecureHash'] ?? '';
        $inputData = [];

        foreach ($getData as $key => $value) {
            if (str_starts_with($key, 'vnp_') && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
                $inputData[$key] = $value;
            }
        }

        ksort($inputData);
        $hashData = "";
        $i = 0;
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode((string)$value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode((string)$value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, Config::VNP_HASH_SECRET);
        return hash_equals(strtolower($secureHash), strtolower((string)$vnp_SecureHash));
    }

    /**
     * Diễn giải mã phản hồi của VNPay sang tiếng Việt thân thiện
     */
    public static function getResponseMessage(string $responseCode): string {
        $codes = [
            '00' => 'Giao dịch thanh toán thành công qua VNPay.',
            '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
            '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking tại ngân hàng.',
            '10' => 'Khách hàng xác thực thông tin thẻ/tài khoản không đúng quá 3 lần.',
            '11' => 'Đã hết hạn chờ thanh toán. Xin vui lòng thực hiện lại giao dịch.',
            '12' => 'Thẻ/Tài khoản của khách hàng bị khóa.',
            '13' => 'Quý khách nhập sai mật khẩu xác thực giao dịch (OTP).',
            '24' => 'Khách hàng hủy giao dịch thanh toán.',
            '51' => 'Tài khoản của quý khách không đủ số dư để thực hiện giao dịch.',
            '65' => 'Tài khoản của quý khách đã vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng thanh toán đang bảo trì.',
            '79' => 'Khách hàng nhập sai mật khẩu thanh toán quá số lần quy định.',
            '99' => 'Các lỗi khác (Lỗi chưa xác định từ cổng thanh toán).'
        ];

        return $codes[$responseCode] ?? 'Giao dịch thanh toán không thành công (Mã phản hồi: ' . htmlspecialchars($responseCode) . ').';
    }

    /**
     * Danh sách phương thức / ngân hàng test phổ biến trên VNPay Sandbox
     */
    public static function getTestBanks(): array {
        return [
            ''          => 'Cổng VNPay (Khách tự chọn QR / Thẻ / Ngân hàng)',
            'VNPAYQR'   => 'Cổng thanh toán quét mã VNPAY-QR',
            'VNBANK'    => 'Thẻ ATM / Tài khoản ngân hàng nội địa',
            'INTCARD'   => 'Thẻ thanh toán quốc tế (Visa, Master, JCB)',
            'NCB'       => 'Ngân hàng NCB (Hỗ trợ tốt nhất trên Sandbox)'
        ];
    }
}

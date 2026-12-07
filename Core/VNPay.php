<?php
// ==============================================================
// CORE VNPAY: TÍCH HỢP CỔNG THANH TOÁN VNPAY SANDBOX (HMAC-SHA512)
// ==============================================================

namespace Core;

class VNPay {
    /**
     * Tạo đường dẫn thanh toán trực tuyến chuyển hướng sang VNPay
     */
    public static function createPaymentUrl(string $bookingCode, float $amount, string $orderInfo, ?string $bankCode = null): string {
        $vnp_Url = Config::VNP_URL;
        $vnp_Returnurl = Config::getVnpReturnUrl();
        $vnp_TmnCode = Config::VNP_TMN_CODE;
        $vnp_HashSecret = Config::VNP_HASH_SECRET;

        $vnp_TxnRef = $bookingCode; // Mã đơn hàng (duy nhất)
        $vnp_OrderInfo = $orderInfo;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = (int)($amount * 100); // VNPay yêu cầu nhân 100 theo đơn vị đồng
        $vnp_Locale = 'vn';
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'; if (!filter_var($vnp_IpAddr, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) { $vnp_IpAddr = '127.0.0.1'; }
        $vnp_CreateDate = date('YmdHis');
        // Link thanh toán hết hạn sau 15 phút (tránh đơn treo bị trả muộn sau khi phòng đã bán)
        $vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes'));

        $inputData = [
            "vnp_Version"        => "2.1.0",
            "vnp_TmnCode"        => $vnp_TmnCode,
            "vnp_Amount"         => $vnp_Amount,
            "vnp_Command"        => "pay",
            "vnp_CreateDate"     => $vnp_CreateDate,
            "vnp_CurrCode"       => "VND",
            "vnp_ExpireDate"     => $vnp_ExpireDate,
            "vnp_IpAddr"         => $vnp_IpAddr,
            "vnp_Locale"         => $vnp_Locale,
            "vnp_OrderInfo"      => $vnp_OrderInfo,
            "vnp_OrderType"      => $vnp_OrderType,
            "vnp_ReturnUrl"      => $vnp_Returnurl,
            "vnp_TxnRef"         => $vnp_TxnRef,
        ];

        if (!empty($bankCode)) {
            $inputData['vnp_BankCode'] = $bankCode;
        }

        // Sắp xếp các tham số theo thứ tự alphabet (quy chuẩn VNPay)
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        // Sinh mã băm HMAC-SHA512
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url = $vnp_Url . "?" . $query . 'vnp_SecureHash=' . $vnpSecureHash;

        return $vnp_Url;
    }

    /**
     * Xác thực tính toàn vẹn chữ ký số phản hồi từ VNPay (Return URL & IPN)
     */
    public static function validateSignature(array $getData): bool {
        $vnp_SecureHash = $getData['vnp_SecureHash'] ?? '';
        unset($getData['vnp_SecureHash']);
        unset($getData['vnp_SecureHashType']);

        // Chỉ các tham số vnp_* mới tham gia chữ ký (chuẩn VNPay).
        // $_GET còn chứa 'url' do router rewrite (?url=payment/vnpay_return) — nếu
        // tính cả nó thì chữ ký luôn sai dù VNPay ký đúng.
        $getData = array_filter(
            $getData,
            fn($key) => str_starts_with((string)$key, 'vnp_'),
            ARRAY_FILTER_USE_KEY
        );

        ksort($getData);
        $hashData = "";
        $i = 0;
        foreach ($getData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, Config::VNP_HASH_SECRET);
        return hash_equals(strtolower($secureHash), strtolower($vnp_SecureHash));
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

        return $codes[$responseCode] ?? 'Giao dịch thanh toán không thành công (Mã lỗi: ' . $responseCode . ').';
    }
}

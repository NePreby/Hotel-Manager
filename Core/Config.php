<?php
// ==============================================================
// CORE CONFIG: CẤU HÌNH HỆ THỐNG HOTEL MANAGER
// ==============================================================

namespace Core;

class Config {
    // 1. Cấu hình Cơ sở dữ liệu MySQL
    public const DB_HOST = '127.0.0.1';
    public const DB_NAME = 'hotel_manager';
    public const DB_USER = 'root';
    public const DB_PASS = '';
    public const DB_CHARSET = 'utf8mb4';

    // 2. Cấu hình Ứng dụng
    public const APP_NAME = 'Hotel Manager';
    public const APP_SLOGAN = 'Hệ thống Quản lý & Đặt phòng Khách sạn Hàng đầu';
    
    // Tự động nhận diện Base URL (hỗ trợ cả localhost và ngrok / reverse proxy)
    public static function getBaseUrl(): string {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
                || (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower($_SERVER['HTTP_X_FORWARDED_SSL']) === 'on')
                || (!empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
                || (!empty($_SERVER['HTTP_HOST']) && str_contains($_SERVER['HTTP_HOST'], 'ngrok'));
        $protocol = $isHttps ? "https://" : "http://";
        $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = str_replace('\\', '/', dirname($scriptName));
        if ($scriptDir === '.' || $scriptDir === '/' || $scriptDir === '\\') {
            $scriptDir = '';
        }
        $baseUrl = rtrim($protocol . $host . $scriptDir, '/') . '/';
        return $baseUrl;
    }

    // 3. Cấu hình Cổng thanh toán VNPay Sandbox
    // Bộ mã kết nối Sandbox tiêu chuẩn theo mô hình MVC mẫu (OFJCAJU7):
    public const VNP_TMN_CODE = 'OFJCAJU7'; // Mã định danh Merchant kết nối (Terminal Id)
    public const VNP_HASH_SECRET = 'UZTIHFIJBCMDUUVKTKBLXAYUIMLOWQRC'; // Khóa bí mật hash SHA-512 Sandbox
    public const VNP_URL = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
    public const VNP_API_URL = 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction';

    // URL phản hồi sau khi khách thanh toán xong trên VNPay (Return URL)
    public static function getVnpReturnUrl(): string {
        return self::getBaseUrl() . 'payment/vnpay_return';
    }

    // URL Webhook tiếp nhận thông báo thanh toán ngầm giữa 2 máy chủ (IPN Webhook)
    public static function getVnpIpnUrl(): string {
        return self::getBaseUrl() . 'payment/vnpay_ipn';
    }
}

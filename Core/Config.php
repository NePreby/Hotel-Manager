<?php
// ==============================================================
// CORE CONFIG: CẤU HÌNH HỆ THỐNG AURASTAY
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
    public const APP_NAME = 'AuraStay Hotels & Resorts';
    public const APP_SLOGAN = 'Nơi kỳ nghỉ thượng lưu mở lối cho những trải nghiệm bất tận';
    
    // Tự động nhận diện Base URL (ví dụ: http://localhost/website hotel manager/)
    public static function getBaseUrl(): string {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = str_replace('\\', '/', dirname($scriptName));
        if ($scriptDir === '.' || $scriptDir === '/' || $scriptDir === '\\') {
            $scriptDir = '';
        }
        $baseUrl = rtrim($protocol . $host . $scriptDir, '/') . '/';
        return $baseUrl;
    }

    // 3. Cấu hình Cổng thanh toán VNPay Sandbox
    public const VNP_TMN_CODE = '2QXUI4B4'; // Mã test Sandbox tiêu chuẩn của VNPay
    public const VNP_HASH_SECRET = 'RAHGSJSUY2TBGUSXSRZDKYAZBGNYUXBN'; // Khóa bí mật hash SHA512 Sandbox
    public const VNP_URL = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
    public const VNP_API_URL = 'https://sandbox.vnpayment.vn/merchant_webapi/api/transaction';

    // URL phản hồi sau khi khách thanh toán xong trên VNPay
    public static function getVnpReturnUrl(): string {
        return self::getBaseUrl() . 'payment/vnpay_return';
    }

    // URL IPN (VNPay gọi thẳng server để chốt trạng thái, không qua trình duyệt khách).
    // Cần khai báo URL này trên Merchant Portal của VNPay (Return URL thì gửi kèm mỗi lần tạo link).
    public static function getVnpIpnUrl(): string {
        return self::getBaseUrl() . 'payment/vnpay_ipn';
    }
}

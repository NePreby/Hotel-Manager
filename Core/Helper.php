<?php
// ==============================================================
// CORE HELPER: CÁC HÀM TIỆN ÍCH DÙNG CHUNG TOÀN HỆ THỐNG
// ==============================================================

namespace Core;

class Helper {
    /**
     * Định dạng số tiền sang định dạng tiền tệ VNĐ (ví dụ: 1.500.000 ₫)
     */
    public static function formatVND(float|int|string $amount): string {
        $num = (float)$amount;
        return number_format($num, 0, ',', '.') . ' ₫';
    }

    /**
     * Định dạng ngày tháng theo chuẩn Việt Nam (d/m/Y hoặc d/m/Y H:i)
     */
    public static function formatDate(?string $datetime, string $format = 'd/m/Y'): string {
        if (!$datetime) return '';
        $timestamp = strtotime($datetime);
        return $timestamp ? date($format, $timestamp) : '';
    }

    /**
     * Tính toán số đêm giữa 2 ngày nhận phòng và trả phòng
     */
    public static function calculateNights(string $checkIn, string $checkOut): int {
        $in = strtotime($checkIn);
        $out = strtotime($checkOut);
        if ($out <= $in) return 1;
        $diff = $out - $in;
        return max(1, (int)round($diff / (60 * 60 * 24)));
    }

    /**
     * Xử lý chống tấn công XSS cho chuỗi văn bản đầu vào
     */
    public static function sanitize(mixed $data): mixed {
        if (is_array($data)) {
            foreach ($data as $key => $val) {
                $data[$key] = self::sanitize($val);
            }
            return $data;
        }
        return htmlspecialchars(trim((string)$data), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sinh mã đặt phòng độc nhất ngẫu nhiên (ví dụ: AURA-89231)
     */
    public static function generateBookingCode(): string {
        return 'AURA-' . strtoupper(substr(uniqid(), -5));
    }

    /**
     * Tạo CSRF Token bảo vệ biểu mẫu Form
     */
    public static function generateCsrfToken(): string {
        Session::start();
        if (!Session::has('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return Session::get('csrf_token');
    }

    /**
     * Xác thực CSRF Token hợp lệ
     */
    public static function verifyCsrfToken(?string $token): bool {
        Session::start();
        $saved = Session::get('csrf_token');
        return !empty($saved) && hash_equals($saved, (string)$token);
    }

    /**
     * Render thẻ input ẩn chứa CSRF Token
     */
    public static function csrfField(): string {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    /**
     * Dịch mã trạng thái kỹ thuật sang tiếng Việt thân thiện
     */
    public static function translateStatus(?string $status): string {
        $status = strtolower(trim((string)$status));
        return match ($status) {
            'available'     => 'Trống (Sẵn sàng)',
            'occupied'      => 'Đang có khách',
            'cleaning'      => 'Đang dọn dẹp',
            'maintenance'   => 'Bảo trì / Sửa chữa',
            'pending'       => 'Chờ xử lý',
            'confirmed'     => 'Đã xác nhận',
            'checked_in'    => 'Đã nhận phòng',
            'checked_out'   => 'Đã trả phòng',
            'cancelled'     => 'Đã hủy',
            'paid'          => 'Đã thanh toán',
            'unpaid'        => 'Chưa thanh toán',
            'refunded'      => 'Đã hoàn tiền',
            'active'        => 'Hoạt động',
            'locked'        => 'Tạm khóa',
            'approved'      => 'Đã duyệt',
            'hidden'        => 'Đang ẩn',
            default         => ucfirst($status)
        };
    }

    /**
     * Kiểm tra URL hiện tại để đánh dấu menu active
     */
    public static function isActiveRoute(string $route): bool {
        $current = $_GET['url'] ?? '';
        $current = trim($current, '/');
        $route = trim($route, '/');
        if ($route === '' || $route === 'home') {
            return $current === '' || $current === 'home';
        }
        return str_starts_with($current, $route);
    }

    /**
     * Chuyển hướng người dùng sang URL khác
     */
    public static function redirect(string $path): void {
        $url = (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))
            ? $path
            : Config::getBaseUrl() . ltrim($path, '/');
        header("Location: " . $url);
        exit;
    }
}

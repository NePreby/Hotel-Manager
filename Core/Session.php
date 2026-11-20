<?php
// ==============================================================
// CORE SESSION: QUẢN LÝ PHIÊN LÀM VIỆC & PHÂN QUYỀN (RBAC)
// ==============================================================

namespace Core;

class Session {
    /**
     * Khởi tạo Session an toàn nếu chưa bắt đầu
     */
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
            
            // Thiết lập Cookie an toàn: Chống đánh cắp qua JS (HttpOnly) & Chống CSRF (SameSite Lax)
            if (!headers_sent()) {
                session_set_cookie_params([
                    'lifetime' => 0,
                    'path' => '/',
                    'domain' => '',
                    'secure' => $isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }
            session_start();
        }
    }

    /**
     * Lưu giá trị vào Session
     */
    public static function set(string $key, mixed $value): void {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Lấy giá trị từ Session
     */
    public static function get(string $key, mixed $default = null): mixed {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Kiểm tra khóa có tồn tại trong Session hay không
     */
    public static function has(string $key): bool {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Xóa một khóa khỏi Session
     */
    public static function remove(string $key): void {
        self::start();
        unset($_SESSION[$key]);
    }

    /**
     * Đặt thông báo Flash (hiển thị 1 lần rồi biến mất)
     */
    public static function setFlash(string $type, string $message): void {
        self::start();
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Lấy và xóa thông báo Flash
     */
    public static function getFlash(string $type): ?string {
        self::start();
        if (isset($_SESSION['flash'][$type])) {
            $msg = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $msg;
        }
        return null;
    }

    /**
     * Đăng nhập người dùng vào Session
     */
    public static function loginUser(array $user): void {
        self::start();
        session_regenerate_id(true); // Tái sinh ID phiên ngăn ngừa Session Fixation
        // Không lưu password hash vào Session
        unset($user['password_hash']);
        $_SESSION['auth_user'] = $user;
    }

    /**
     * Đăng xuất người dùng
     */
    public static function logout(): void {
        self::start();
        unset($_SESSION['auth_user']);
        session_regenerate_id(true);
    }

    /**
     * Lấy thông tin người dùng hiện tại
     */
    public static function user(): ?array {
        self::start();
        return $_SESSION['auth_user'] ?? null;
    }

    /**
     * Kiểm tra người dùng đã đăng nhập chưa
     */
    public static function isLoggedIn(): bool {
        return self::user() !== null;
    }

    /**
     * Kiểm tra quyền Quản trị viên tối cao (Admin)
     */
    public static function isAdmin(): bool {
        $user = self::user();
        return $user && ($user['role'] === 'admin');
    }

    /**
     * Kiểm tra quyền Nhân viên hoặc Quản trị viên (Admin & Staff)
     */
    public static function isStaffOrAdmin(): bool {
        $user = self::user();
        return $user && in_array($user['role'], ['admin', 'staff']);
    }
}

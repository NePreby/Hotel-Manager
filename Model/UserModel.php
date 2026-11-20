<?php
// ==============================================================
// MODEL: USER (QUẢN LÝ TÀI KHOẢN VÀ XÁC THỰC)
// ==============================================================

namespace Model;

use Core\DB;

class UserModel extends DB {
    public function __construct() {
        parent::__construct();
    }
    /**
     * Tìm tài khoản theo Email
     */
    public function findByEmail(string $email): ?array {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        return DB::fetchOne($sql, [':email' => $email]);
    }

    /**
     * Tìm tài khoản theo ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT id, full_name, email, phone, role, status, avatar, membership_tier, points, created_at 
                FROM users WHERE id = :id LIMIT 1";
        return DB::fetchOne($sql, [':id' => $id]);
    }

    /**
     * Đăng ký tài khoản người dùng mới
     */
    public function register(string $name, string $email, string $phone, string $password, string $role = 'customer'): int {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (full_name, email, phone, password_hash, role, status, membership_tier, points) 
                VALUES (:name, :email, :phone, :password_hash, :role, 'active', 'Aura Classic', 0)";
        DB::execute($sql, [
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':password_hash' => $hash,
            ':role' => $role
        ]);
        return (int)DB::lastInsertId();
    }

    /**
     * Kiểm tra mật khẩu bcrypt
     */
    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    /**
     * Lấy toàn bộ danh sách người dùng cho Quản trị viên
     */
    public function getAllUsers(?string $role = null): array {
        $sql = "SELECT id, full_name, email, phone, role, status, membership_tier, points, created_at FROM users";
        $params = [];
        if ($role) {
            $sql .= " WHERE role = :role";
            $params[':role'] = $role;
        }
        $sql .= " ORDER BY id DESC";
        return DB::fetchAll($sql, $params);
    }

    /**
     * Cập nhật trạng thái khóa/mở tài khoản
     */
    public function updateStatus(int $userId, string $status): bool {
        $sql = "UPDATE users SET status = :status WHERE id = :id";
        return DB::execute($sql, [':status' => $status, ':id' => $userId]) > 0;
    }

    /**
     * Cập nhật thông tin hồ sơ cá nhân
     */
    public function updateProfile(int $userId, string $fullName, string $phone): bool {
        $sql = "UPDATE users SET full_name = :full_name, phone = :phone WHERE id = :id";
        return DB::execute($sql, [
            ':full_name' => $fullName,
            ':phone' => $phone,
            ':id' => $userId
        ]) >= 0;
    }

    /**
     * Đổi mật khẩu tài khoản
     */
    public function updatePassword(int $userId, string $newPassword): bool {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password_hash = :hash WHERE id = :id";
        return DB::execute($sql, [':hash' => $hash, ':id' => $userId]) > 0;
    }
}

<?php
// ==============================================================
// CONTROLLER: ADMIN USER (QUẢN LÝ TÀI KHOẢN VÀ PHÂN QUYỀN RBAC)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Model\UserModel;

class AdminUser extends Controller {
    private UserModel $userModel;

    public function __construct() {
        $this->requireAdmin(); // Chỉ tài khoản Admin tối cao mới được quản trị người dùng
        $this->userModel = $this->model('UserModel');
    }

    /**
     * Danh sách tài khoản người dùng và nhân viên
     */
    public function index(): void {
        $role = $_GET['role'] ?? null;
        $users = $this->userModel->getAllUsers($role);

        $this->view('AdminUserView', [
            'pageTitle'   => 'Quản lý Tài khoản & Phân quyền | Hotel Manager Admin',
            'users'       => $users,
            'currentRole' => $role
        ]);
    }

    /**
     * Khóa hoặc mở khóa tài khoản người dùng
     */
    public function toggle_status(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)($_POST['user_id'] ?? 0);
            $status = $_POST['status'] ?? 'active';

            if ($userId > 0 && in_array($status, ['active', 'locked'])) {
                $this->userModel->updateStatus($userId, $status);
                Session::setFlash('success', "Cập nhật trạng thái tài khoản thành công.");
            }
        }
        $this->redirect('adminUser');
    }
}

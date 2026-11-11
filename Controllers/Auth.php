<?php
// ==============================================================
// CONTROLLER: AUTH (ĐĂNG NHẬP, ĐĂNG KÝ, ĐĂNG XUẤT & PHÂN QUYỀN)
// ==============================================================

namespace Controllers;

use Core\Controller;
use Core\Session;
use Core\Helper;
use Model\UserModel;

class Auth extends Controller {
    /**
     * Màn hình đăng nhập tài khoản
     */
    public function login(): void {
        if (Session::isLoggedIn()) {
            $user = Session::user();
            if ($user['role'] === 'admin' || $user['role'] === 'staff') {
                $this->redirect('dashboard');
            } else {
                $this->redirect('profile');
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                Session::setFlash('error', 'Vui lòng điền đầy đủ Email và Mật khẩu.');
                $this->redirect('auth/login');
            }

            $userModel = new UserModel();
            $user = $userModel->findByEmail($email);

            if ($user && $userModel->verifyPassword($password, $user['password_hash'])) {
                if ($user['status'] === 'locked') {
                    Session::setFlash('error', 'Tài khoản của quý khách hiện đang bị tạm khóa. Vui lòng liên hệ lễ tân.');
                    $this->redirect('auth/login');
                }

                Session::loginUser($user);
                Session::setFlash('success', 'Chào mừng ' . htmlspecialchars($user['full_name']) . ' đã trở lại với AuraStay!');

                if ($user['role'] === 'admin' || $user['role'] === 'staff') {
                    $this->redirect('dashboard');
                } else {
                    $this->redirect('profile');
                }
            } else {
                Session::setFlash('error', 'Email hoặc mật khẩu không chính xác.');
                $this->redirect('auth/login');
            }
        }

        $this->view('LoginView', [
            'pageTitle' => 'Đăng nhập | AuraStay Hotels & Resorts'
        ]);
    }

    /**
     * Màn hình đăng ký thành viên mới
     */
    public function register(): void {
        if (Session::isLoggedIn()) {
            $this->redirect('profile');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                Session::setFlash('error', 'Vui lòng điền đầy đủ các thông tin bắt buộc.');
                $this->redirect('auth/register');
            }

            if ($password !== $confirmPassword) {
                Session::setFlash('error', 'Mật khẩu xác nhận không trùng khớp.');
                $this->redirect('auth/register');
            }

            if (strlen($password) < 6) {
                Session::setFlash('error', 'Mật khẩu phải có độ dài tối thiểu từ 6 ký tự.');
                $this->redirect('auth/register');
            }

            $userModel = new UserModel();
            $existing = $userModel->findByEmail($email);
            if ($existing) {
                Session::setFlash('error', 'Địa chỉ email này đã được sử dụng trên hệ thống.');
                $this->redirect('auth/register');
            }

            $userId = $userModel->register($name, $email, $phone, $password);
            $newUser = $userModel->findById($userId);
            Session::loginUser($newUser);

            Session::setFlash('success', 'Chúc mừng quý khách đã gia nhập câu lạc bộ thành viên AuraStay Club!');
            $this->redirect('profile');
        }

        $this->view('RegisterView', [
            'pageTitle' => 'Đăng ký Hội viên | AuraStay Hotels & Resorts'
        ]);
    }

    /**
     * Đăng xuất tài khoản
     */
    public function logout(): void {
        Session::logout();
        Session::setFlash('success', 'Đăng xuất tài khoản thành công.');
        $this->redirect('home');
    }
}

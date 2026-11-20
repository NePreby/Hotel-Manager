<?php
// ==============================================================
// CORE CONTROLLER: LỚP ĐIỀU KHIỂN CƠ SỞ (BASE CONTROLLER)
// ==============================================================

namespace Core;

class Controller {
    /**
     * Nạp và khởi tạo đối tượng Model
     */
    protected function model(string $modelName): object {
        $file = __DIR__ . '/../Model/' . $modelName . '.php';
        if (file_exists($file)) {
            require_once $file;
            $class = "Model\\" . $modelName;
            if (class_exists($class)) {
                return new $class();
            }
        }
        die("Lỗi MVC: Không tìm thấy Model [{$modelName}] tại [{$file}]");
    }

    /**
     * Nạp và hiển thị View kèm dữ liệu (tự động truyền $baseUrl và $currentUser)
     */
    protected function view(string $viewName, array $data = []): void {
        // Tự động cung cấp các biến môi trường chuẩn cho View nếu chưa có
        if (!isset($data['baseUrl'])) {
            $data['baseUrl'] = $this->getBaseUrl();
        }
        if (!isset($data['currentUser'])) {
            $data['currentUser'] = $this->currentUser();
        }

        // Giải nén các biến từ mảng dữ liệu để View có thể truy cập trực tiếp
        extract($data);

        $viewFile = __DIR__ . '/../Views/' . $viewName . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Lỗi MVC: Không tìm thấy View [{$viewName}] tại [{$viewFile}]");
        }
    }

    /**
     * Lấy đường dẫn gốc của ứng dụng (ví dụ: /website%20hotel%20manager/)
     */
    public function getBaseUrl(): string {
        return Config::getBaseUrl();
    }

    /**
     * Kiểm tra trạng thái đã đăng nhập của người dùng
     */
    public function isLoggedIn(): bool {
        return Session::isLoggedIn();
    }

    /**
     * Lấy thông tin tài khoản hiện tại đang đăng nhập
     */
    public function currentUser(): ?array {
        return Session::user();
    }

    /**
     * Middleware xác thực tài khoản quản trị (tương thích mẫu MVC Hảo)
     */
    public function checkAuth(): void {
        $this->requireStaffOrAdmin();
    }

    /**
     * Chuyển hướng người dùng sang đường dẫn nội bộ hoặc bên ngoài
     */
    protected function redirect(string $path): void {
        Helper::redirect($path);
    }

    /**
     * Trả về dữ liệu dạng JSON cho các yêu cầu AJAX / API
     */
    protected function json(mixed $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * Chặn và chuyển hướng nếu người dùng chưa đăng nhập
     */
    protected function requireAuth(): void {
        if (!Session::isLoggedIn()) {
            Session::setFlash('error', 'Vui lòng đăng nhập để tiếp tục trải nghiệm.');
            $this->redirect('auth/login');
        }
    }

    /**
     * Chặn truy cập nếu người dùng không phải Quản trị viên (Admin)
     */
    protected function requireAdmin(): void {
        $this->requireAuth();
        if (!Session::isAdmin()) {
            Session::setFlash('error', 'Bạn không có quyền truy cập vào khu vực Quản trị.');
            $this->redirect('home');
        }
    }

    /**
     * Chặn truy cập nếu người dùng không phải Nhân viên hoặc Quản trị viên
     */
    protected function requireStaffOrAdmin(): void {
        $this->requireAuth();
        if (!Session::isStaffOrAdmin()) {
            Session::setFlash('error', 'Khu vực này chỉ dành cho Nhân viên hoặc Quản trị viên.');
            $this->redirect('home');
        }
    }
}

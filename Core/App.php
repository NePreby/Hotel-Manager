<?php
// ==============================================================
// CORE APP: BỘ ĐỊNH TUYẾN ROUTER CHO TOÀN BỘ HỆ THỐNG MVC
// ==============================================================

namespace Core;

class App {
    protected string $controller = 'Home';
    protected string $action = 'index';
    protected array $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        // 1. Xử lý Controller
        if (!empty($url[0])) {
            $controllerName = ucfirst($url[0]);
            $controllerFile = __DIR__ . '/../Controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                unset($url[0]);
            } else {
                // Nếu không tìm thấy controller, chuyển hướng về 404 hoặc Home
                $this->controller = 'Home';
            }
        }

        // Nạp file Controller
        require_once __DIR__ . '/../Controllers/' . $this->controller . '.php';
        $controllerClass = "Controllers\\" . $this->controller;
        $controllerInstance = new $controllerClass();

        // 2. Xử lý Action (Phương thức)
        if (isset($url[1])) {
            $methodName = $url[1];
            if (method_exists($controllerInstance, $methodName)) {
                $this->action = $methodName;
                unset($url[1]);
            }
        }

        // 3. Xử lý Tham số (Parameters)
        $this->params = $url ? array_values($url) : [];

        // 4. Kích hoạt Action kèm Params
        call_user_func_array([$controllerInstance, $this->action], $this->params);
    }

    /**
     * Tách và làm sạch chuỗi URL từ $_GET['url'] chuẩn MVC
     */
    protected function parseUrl(): array {
        if (isset($_GET['url'])) {
            $url = trim($_GET['url'], '/');
            // Chỉ giữ lại ký tự hợp lệ: a-z, A-Z, 0-9, gạch dưới _, gạch ngang - và gạch chéo /
            $url = preg_replace('/[^a-zA-Z0-9_\-\/]/', '', $url);
            // Loại bỏ các phần tử rỗng nếu người dùng gõ nhiều dấu //
            return array_values(array_filter(explode('/', $url)));
        }
        return [];
    }
}

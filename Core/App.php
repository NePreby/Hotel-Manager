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
     * Tách và làm sạch chuỗi URL từ $_GET['url']
     */
    protected function parseUrl(): array {
        if (isset($_GET['url'])) {
            $raw = trim($_GET['url'], '/');
            $clean = filter_var($raw, FILTER_SANITIZE_URL);
            return explode('/', $clean);
        }
        return [];
    }
}

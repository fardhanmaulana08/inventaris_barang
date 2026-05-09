<?php
// ============================================================
// FILE: app/Core/App.php
// Router utama — parsing URL dan dispatch ke Controller/Method
// Format URL: /controller/method/param
// Contoh: /stok/tambah → StokController::tambah()
// ============================================================

namespace Core;

class App
{
    private string $controller;
    private string $method;
    private array  $params;

    // Namespace prefix untuk semua Controller
    private const CONTROLLER_NAMESPACE = 'Controllers\\';

    public function __construct()
    {
        // Parse URL dari query string yang dikirim .htaccess
        $url = $this->parseUrl();

        // Tentukan Controller (segment pertama URL)
        $controllerName = !empty($url[0])
            ? ucfirst(strtolower($url[0])) . 'Controller'
            : 'DashboardController';

        $controllerClass = self::CONTROLLER_NAMESPACE . $controllerName;
        $controllerFile  = APP_PATH . 'Controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $this->controller = $controllerClass;
        } else {
            // Controller tidak ditemukan → redirect ke 404
            require_once APP_PATH . 'Controllers/ErrorController.php';
            $this->controller = self::CONTROLLER_NAMESPACE . 'ErrorController';
        }

        // Inisialisasi controller
        $controllerInstance = new $this->controller();

        // Tentukan Method (segment kedua URL)
        $this->method = isset($url[1]) && method_exists($controllerInstance, $url[1])
            ? $url[1]
            : 'index';

        // Sisa segmen URL menjadi parameter
        $this->params = array_slice($url, 2);

        // Panggil method dengan parameter
        call_user_func_array([$controllerInstance, $this->method], $this->params);
    }

    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            // Hapus karakter berbahaya, trim slash, pecah per segmen
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}

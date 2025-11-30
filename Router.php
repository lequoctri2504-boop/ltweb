<?php
// Router.php

class Router {
    private $routes = [];

    // Thêm route
    public function add($method, $uri, $controller, $action) {
        $this->routes[strtoupper($method)][$uri] = ['controller' => $controller, 'action' => $action];
    }

    public function dispatch($uri, $method) {
        $uri = strtok($uri, '?'); // Loại bỏ query string
        $method = strtoupper($method);

        if (isset($this->routes[$method])) {
            // Kiểm tra route tĩnh
            if (isset($this->routes[$method][$uri])) {
                $route = $this->routes[$method][$uri];
                $this->execute($route['controller'], $route['action']);
                return;
            }

            // Kiểm tra route động (ví dụ: chi tiết sản phẩm /product/slug)
            $parts = explode('/', trim($uri, '/'));
            
            if ($parts[0] === 'product' && count($parts) === 2) {
                // Route: /product/{slug}
                $slug = $parts[1];
                $controller = new ProductController();
                $controller->detail($slug);
                return;
            }
        }
        
        // Route không tồn tại
        http_response_code(404);
        include __DIR__ . '/views/404.php';
    }
    
    private function execute($controllerName, $actionName) {
        require_once __DIR__ . '/controllers/' . $controllerName . '.php';
        $controller = new $controllerName();
        $controller->$actionName();
    }
}
?>
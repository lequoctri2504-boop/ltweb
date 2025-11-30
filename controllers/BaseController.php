<?php
// controllers/BaseController.php

class BaseController {
    public function __construct() {
        // Kiểm tra session user ở đây nếu cần cho mọi controller
    }

    // Hàm helper để load View và truyền dữ liệu
    protected function view($path, $data = []) {
        // Chuyển mảng $data thành các biến cục bộ
        extract($data); 
        
        // Định nghĩa đường dẫn view
        $viewPath = __DIR__ . '/../views/' . $path . '.php';

        if (file_exists($viewPath)) {
            // Load view
            require $viewPath;
        } else {
            die("Lỗi: Không tìm thấy view tại " . $viewPath);
        }
    }
    
    // Hàm helper để kiểm tra quyền Admin
    protected function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN';
    }
}
?>
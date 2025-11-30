<?php
// admin/index.php

// Bắt đầu session nếu chưa có
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Tải các Controller Admin cần thiết
require_once __DIR__ . '/../controllers/admin/AdminController.php';        // Cho Dashboard, Orders, Customers
require_once __DIR__ . '/../controllers/admin/AdminProductController.php'; // Cho CRUD Sản phẩm

/**
 * Hàm điều phối các request trong khu vực Admin.
 * @param string $uri Đường dẫn URI hiện tại.
 */
function dispatchAdmin($uri) {
    // Loại bỏ '/admin' và các tham số truy vấn (query string) khỏi URI
    $path = trim(str_replace('/admin', '', strtok($uri, '?')), '/');
    
    // Phân tích đường dẫn thành các phần tử (products, edit, 1)
    $parts = explode('/', $path);
    $action = $parts[1] ?? null;
    $id = $parts[2] ?? null;

    // Khởi tạo các Controller
    // Lưu ý: Các Controller này tự động kiểm tra quyền Admin trong constructor
    $adminController = new AdminController();
    $productController = new AdminProductController();
    
    // ==========================================================
    // LOGIC ĐIỀU PHỐI (ROUTING)
    // ==========================================================
    
    // 1. Dashboard (Trang chủ Admin)
    if ($path === '' || $path === 'dashboard') {
        $adminController->dashboard();
    
    // 2. Quản lý Sản phẩm
    } elseif ($parts[0] === 'products') {
        if ($action === 'add') {
            // /admin/products/add
            $productController->add();
        } elseif ($action === 'edit' && is_numeric($id)) {
            // /admin/products/edit/1
            // Chuyển ID sản phẩm vào hàm edit
            $productController->edit($id); 
        } elseif ($action === 'delete') {
            // /admin/products/delete?id=1
            $productController->delete(); 
        } else {
            // /admin/products (Danh sách)
            $productController->index();
        }
        
    // 3. Quản lý Đơn hàng
    } elseif ($parts[0] === 'orders') {
        $adminController->orders();
        
    // 4. Quản lý Khách hàng
    } elseif ($parts[0] === 'customers') {
        $adminController->customers();
        
    // 5. Lỗi 404
    } else {
        http_response_code(404);
        echo "<h1>404 - Admin Page Not Found</h1>";
    }
}

// Thực thi điều phối
dispatchAdmin($_SERVER['REQUEST_URI']);

exit();
?>
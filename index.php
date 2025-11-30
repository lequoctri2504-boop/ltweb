<?php
// index.php - Front Controller

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ==========================================================
// 1. CẤU HÌNH VÀ TẢI THƯ VIỆN CƠ BẢN
// ==========================================================

// Định nghĩa hằng số ROOT_PATH (rất quan trọng cho việc include file)
define('ROOT_PATH', __DIR__);

// Tải lớp Router
require_once 'Router.php';

// Tải các Controller cơ bản
require_once 'controllers/BaseController.php';
require_once 'controllers/ProductController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/CartController.php';
require_once 'controllers/AccountController.php';

// ==========================================================
// 2. XỬ LÝ ĐƯỜNG DẪN (URI) TRONG MÔI TRƯỜNG SUBDIRECTORY (WAMP)
// ==========================================================

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// KHU VỰC CẦN CHỈNH SỬA: Tên thư mục gốc của dự án trên localhost
// Dựa trên ảnh của bạn, tôi đặt là '/ban_dien_thoai_ca_nhan'
$basePath = '/ban_dien_thoai_ca_nhan'; 

// Loại bỏ tiền tố base path khỏi URI
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Xóa query string (tham số sau ?) khỏi URI nếu có
$uri = strtok($uri, '?');

// Đảm bảo URI không bao giờ rỗng (trang chủ)
if (empty($uri)) {
    $uri = '/';
}


// ==========================================================
// 3. ĐỊNH NGHĨA ROUTE FRONT-END
// ==========================================================

$router = new Router();

// Trang chủ
$router->add('GET', '/', 'ProductController', 'index');

// Chi tiết sản phẩm (sử dụng slug)
// Route sẽ là /product/iphone-15-pro-max
$router->add('GET', '/product/([a-z0-9-]+)', 'ProductController', 'detail');

// Giỏ hàng & Thanh toán
$router->add('GET', '/cart', 'CartController', 'index');
$router->add('GET', '/checkout', 'CartController', 'checkout');
$router->add('POST', '/checkout/process', 'CartController', 'processCheckout');

// Đăng nhập & Đăng xuất
$router->add('GET', '/login', 'AuthController', 'showLogin');
$router->add('POST', '/login', 'AuthController', 'login');
$router->add('GET', '/logout', 'AuthController', 'logout');
// Giả lập Social Login
$router->add('GET', '/login/google', 'AuthController', 'socialLogin');

// Tài khoản cá nhân
$router->add('GET', '/account', 'AccountController', 'index');
$router->add('POST', '/account/update', 'AccountController', 'updateProfile');


// ==========================================================
// 4. LOGIC ĐIỀU PHỐI CHÍNH
// ==========================================================

// Nếu đường dẫn bắt đầu bằng '/admin', chuyển sang Admin Router
if (strpos($uri, '/admin') === 0) {
    // Điều chỉnh URI cho Admin Router (loại bỏ /admin)
    $_SERVER['REQUEST_URI'] = substr($uri, 6);
    require_once 'admin/index.php';
} else {
    // Điều phối các route FRONT-END
    $router->dispatch($uri, $method);
}

?>
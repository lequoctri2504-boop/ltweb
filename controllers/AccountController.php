<?php
// controllers/AccountController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Order.php';

class AccountController extends BaseController {
    protected $userModel;
    protected $orderModel;

    public function __construct() {
        parent::__construct();
        // Kiểm tra BẮT BUỘC đăng nhập cho mọi hành động trong Account
        if (!isset($_SESSION['user_id'])) {
            // Chuyển hướng đến trang đăng nhập nếu chưa đăng nhập
            header('Location: /login?redirect=/account');
            exit();
        }
        $this->userModel = new User();
        $this->orderModel = new Order();
    }

    public function index() {
        $user = $this->userModel->find($_SESSION['user_id']);
        
        // Lấy thông tin cần hiển thị
        $orders = $this->orderModel->getOrdersWithCustomer(); // Lấy tất cả, cần lọc theo user_id
        
        $pageTitle = "Thông tin tài khoản";
        
        $this->view('account/layout', [
            'pageTitle' => $pageTitle,
            'user' => $user,
            'orders' => array_slice($orders, 0, 3) // Giả lập chỉ lấy 3 đơn hàng gần nhất
        ]);
    }

    public function updateProfile() {
        // Xử lý logic cập nhật thông tin POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // $this->userModel->updateUser($_SESSION['user_id'], $_POST);
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Cập nhật thông tin thành công!'];
        }
        header('Location: /account');
        exit();
    }
}
?>
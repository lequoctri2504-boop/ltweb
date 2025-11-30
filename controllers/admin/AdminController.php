<?php
// controllers/admin/AdminController.php
require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../models/User.php';

class AdminController extends BaseController {
    protected $orderModel;
    protected $userModel;

    public function __construct() {
        parent::__construct();
        // Kiểm tra quyền Admin
        if (!$this->isAdmin()) {
            header('Location: /login');
            exit();
        }
        $this->orderModel = new Order();
        $this->userModel = new User();
    }
    
    // Hàm hiển thị Dashboard (Chuyển từ AdminProductController)
    public function dashboard() {
        // ... (Logic lấy dữ liệu thống kê nếu cần)
        $this->adminView('dashboard', ['pageTitle' => 'Dashboard', 'activeAdmin' => 'dashboard']);
    }

    // Quản lý Đơn hàng
    public function orders() {
        $orders = $this->orderModel->getOrdersWithCustomer();

        $this->adminView('order/list', [
            'pageTitle' => 'Quản lý Đơn hàng', 
            'activeAdmin' => 'orders',
            'orders' => $orders
        ]);
    }

    // Quản lý Khách hàng
    public function customers() {
        $customers = $this->userModel->getAllCustomers();

        $this->adminView('customer/list', [
            'pageTitle' => 'Danh sách Khách hàng', 
            'activeAdmin' => 'customers',
            'customers' => $customers
        ]);
    }
    
    /**
     * Hàm helper để load View Admin (bao gồm header, sidebar)
     */
    protected function adminView($path, $data = []) {
        extract($data);
        $_SESSION['admin_nav'] = $activeAdmin ?? 'dashboard'; 
        
        include __DIR__ . '/../../views/admin/layout/header.php';
        include __DIR__ . '/../../views/admin/layout/sidebar.php';
        require __DIR__ . '/../../views/admin/' . $path . '.php';
        include __DIR__ . '/../../views/admin/layout/footer.php';
    }
}
?>
<?php
// controllers/CartController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/BaseModel.php'; // Cần sử dụng model nếu truy vấn SP

class CartController extends BaseController {
    
    // Giả lập dữ liệu giỏ hàng từ file cart.html để hiển thị
    private function getDummyCartData() {
        return [
            [
                'name' => 'iPhone 15 Pro Max 256GB',
                'variant' => 'Màu: Titan Đen | Dung lượng: 256GB',
                'image' => 'https://images.unsplash.com/photo-1592286927505-128d151c5874?w=150&h=150&fit=crop',
                'quantity' => 1,
                'price_new' => 28990000,
                'price_old' => 33990000,
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra 12GB',
                'variant' => 'Màu: Titanium Gray | Dung lượng: 512GB',
                'image' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=150&h=150&fit=crop',
                'quantity' => 1,
                'price_new' => 26990000,
                'price_old' => 33990000,
            ]
        ];
    }
    
    public function index() {
        // Trong môi trường PHP thuần, bạn sẽ gọi:
        // $cartItems = $this->cartModel->getItemsFromUser($_SESSION['user_id']);
        
        $cartItems = $this->getDummyCartData();
        $subtotal = 55980000; 
        $discount = 11000000;
        $total = $subtotal - $discount;

        $pageTitle = "Giỏ hàng";
        
        $this->view('product/cart', [
            'pageTitle' => $pageTitle,
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'activeNav' => 'cart'
        ]);
    }
    
    public function checkout() {
        // Kiểm tra đăng nhập trước khi thanh toán
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login?redirect=/checkout');
            exit();
        }
        
        $cartItems = $this->getDummyCartData();
        $subtotal = 55980000; 
        $discount = 11000000;
        $total = $subtotal - $discount;
        
        $pageTitle = "Thanh toán";
        
        $this->view('product/checkout', [
            'pageTitle' => $pageTitle,
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'activeNav' => 'checkout'
        ]);
    }

    public function processCheckout() {
        // Xử lý logic đặt hàng POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Validate dữ liệu
            // 2. Lưu thông tin đơn hàng vào bảng don_hang và don_hang_chi_tiet
            // 3. Giảm tồn kho (bien_the_san_pham.ton_kho)
            // 4. Xóa giỏ hàng (gio_hang, gio_hang_chi_tiet)
            
            // Giả lập lưu thành công
            $_SESSION['order_success'] = true;
            header('Location: /account?section=orders');
            exit();
        }
    }
}
?>
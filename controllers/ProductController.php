<?php
// controllers/ProductController.php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/BaseController.php';

class ProductController extends BaseController {
    protected $productModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
    }

    public function index() {
        $featuredProducts = $this->productModel->getFeaturedProducts();
        $pageTitle = "Trang Chủ PhoneShop";
        
        $this->view('home/index', ['pageTitle' => $pageTitle, 'products' => $featuredProducts]);
    }

    // public function detail($slug = null) {
    //     if (!$slug) {
    //         // Chuyển hướng 404 hoặc về trang chủ
    //         header("Location: /");
    //         return;
    //     }
        
    //     // Giả sử có hàm findBySlug trong Product Model
    //     // $product = $this->productModel->findBySlug($slug);
        
    //     $pageTitle = "Chi tiết sản phẩm";
    //     $this->view('product/detail', ['pageTitle' => $pageTitle, /* 'product' => $product */]);
    // }
    public function detail($slug = null) {
        if (!$slug) {
            header("Location: /");
            exit();
        }
        
        // --- LOGIC LẤY DỮ LIỆU THỰC TẾ ---
        // Giả sử có hàm findBySlug trong Product Model
        // $product = $this->productModel->findBySlug($slug);
        
        // Nếu $product không tìm thấy, chuyển hướng 404
        // if (!$product) {
        //     include __DIR__ . '/../views/404.php';
        //     return;
        // }
        
        // --- DỮ LIỆU GIẢ LẬP ĐỂ HIỂN THỊ VIEW (Tương tự như dữ liệu main.js) ---
        $product = [
            'ten' => 'iPhone 15 Pro Max',
            'gia_new' => 28990000,
            'gia_old' => 33990000,
            'hinh_anh' => 'ip17promax.png',
            'mo_ta_ngan' => 'Titanium. Mạnh mẽ. Nhẹ hơn bao giờ hết.',
            'mau_sac' => ['Titan Den', 'Titan Tu Nhien', 'Titan Xanh'],
            'dung_luong' => ['128GB', '256GB', '512GB']
        ];
        
        $pageTitle = htmlspecialchars($product['ten']);
        
        $this->view('product/detail', [
            'pageTitle' => $pageTitle, 
            'product' => $product,
            'activeNav' => 'dienthoai'
        ]);
    }
    
    // ... Các hàm khác như listByCategory, search, v.v.
}
?>
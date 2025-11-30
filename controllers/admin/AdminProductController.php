<?php
// controllers/admin/AdminProductController.php
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../controllers/BaseController.php';

class AdminProductController extends BaseController {
    protected $productModel;

    public function __construct() {
        parent::__construct();
        if (!$this->isAdmin()) {
            // Chuyển hướng nếu không phải Admin
            header('Location: /login');
            exit();
        }
        $this->productModel = new Product();
    }

    public function index() {
        // Lấy dữ liệu cho trang Products List
        $products = $this->productModel->all(); 
        
        $this->adminView('product/list', ['products' => $products, 'pageTitle' => 'Quản lý Sản phẩm', 'activeAdmin' => 'products']);
    }

    // Hàm hiển thị Dashboard
    public function dashboard() {
        // Lấy dữ liệu thống kê nếu cần (ví dụ: tổng số đơn hàng, SP)
        $this->adminView('dashboard', ['pageTitle' => 'Dashboard', 'activeAdmin' => 'dashboard']);
    }
    
    
    // Hàm helper để load View Admin (bao gồm header và sidebar)
    protected function adminView($path, $data = []) {
        extract($data);
        // Lưu active nav vào session để sidebar biết được mục nào đang được chọn
        $_SESSION['admin_nav'] = $activeAdmin ?? 'dashboard'; 
        
        include __DIR__ . '/../../views/admin/layout/header.php';
        include __DIR__ . '/../../views/admin/layout/sidebar.php';
        // Load nội dung chính
        require __DIR__ . '/../../views/admin/' . $path . '.php';
        include __DIR__ . '/../../views/admin/layout/footer.php';
    }
    public function add() {
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            
            // Xử lý upload ảnh (đơn giản)
            $uploadDir = ROOT_PATH . '/assets/images/';
            $imageName = $_FILES['hinh_anh_mac_dinh']['name'];
            $targetFile = $uploadDir . basename($imageName);
            
            if (move_uploaded_file($_FILES['hinh_anh_mac_dinh']['tmp_name'], $targetFile)) {
                $data['hinh_anh_mac_dinh'] = basename($imageName);
            } else {
                $data['hinh_anh_mac_dinh'] = null;
                $errors[] = "Lỗi upload ảnh.";
            }

            // Tạo slug tự động nếu không nhập
            if (empty($data['slug'])) {
                $data['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['ten'])));
            }
            
            // Thêm sản phẩm vào DB
            if (empty($errors)) {
                $newId = $this->productModel->createProduct($data);
                if ($newId) {
                    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Thêm sản phẩm thành công!'];
                    header('Location: /admin/products');
                    exit();
                } else {
                    $errors[] = "Lỗi DB: Không thể thêm sản phẩm.";
                }
            }
        }
        
        $this->adminView('product/add', [
            'pageTitle' => 'Thêm Sản phẩm', 
            'activeAdmin' => 'products', 
            'errors' => $errors,
            'success' => $success
        ]);
    }
    
    public function edit() {
        $id = $_GET['id'] ?? null;
        $product = $this->productModel->find($id);

        if (!$product) {
            $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Không tìm thấy sản phẩm.'];
            header('Location: /admin/products');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            // ... (Xử lý update tương tự add) ...
            $isUpdated = $this->productModel->updateProduct($id, $data);
            
            if ($isUpdated) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Cập nhật sản phẩm thành công!'];
                header('Location: /admin/products');
                exit();
            } else {
                // Xử lý lỗi
            }
        }
        
        $this->adminView('product/edit', [
            'pageTitle' => 'Sửa Sản phẩm', 
            'activeAdmin' => 'products', 
            'productEdit' => $product
        ]);
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            $isDeleted = $this->productModel->deleteProduct($id);
            if ($isDeleted) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Xóa sản phẩm thành công!'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Lỗi xóa sản phẩm.'];
            }
        }
        
        header('Location: /admin/products');
        exit();
    }
}
?>
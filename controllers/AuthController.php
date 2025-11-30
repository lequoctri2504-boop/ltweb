<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/social_login.php';
require_once __DIR__ . '/BaseController.php';

// Cần include thư viện Google Client API nếu dùng thực tế
// require_once 'vendor/autoload.php'; 

class AuthController extends BaseController {
    protected $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }
    
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            return;
        }

        // Tạo URL đăng nhập Google (Cần thư viện Google Client)
        // $googleClient = new Google\Client(); ...
        // $authUrl = $googleClient->createAuthUrl();
        $authUrlGoogle = GOOGLE_REDIRECT_URI; // Tạm thời
        $authUrlFacebook = FB_REDIRECT_URI; // Tạm thời

        $pageTitle = "Đăng nhập";
        $this->view('auth/login', ['pageTitle' => $pageTitle, 'googleUrl' => $authUrlGoogle, 'facebookUrl' => $authUrlFacebook]);
    }

    public function loginGoogle() {
        // Đây chỉ là khung sườn, cần triển khai logic OAuth 2.0 đầy đủ
        if (isset($_GET['code'])) {
            // 1. Dùng code để lấy Access Token
            // 2. Dùng Access Token để lấy thông tin User (email, name)
            
            // Giả định đã lấy được thông tin user từ Google
            $googleUser = ['email' => 'test_google@example.com', 'ho_ten' => 'Google User', 'social_id' => '12345'];
            
            $this->processSocialLogin($googleUser['email'], $googleUser['ho_ten'], 'GOOGLE');
        } else {
            // Xử lý lỗi hoặc chuyển hướng đến trang đăng nhập
            header('Location: ' . LOGIN_URL);
        }
    }

    private function processSocialLogin($email, $ho_ten, $provider) {
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            // Tạo User mới (Mật khẩu tự sinh)
            $userId = $this->userModel->createUserFromSocial($ho_ten, $email, $provider, 'N/A');
            $user = $this->userModel->find($userId);
        }

        if ($user) {
             // Đăng nhập thành công, lưu vào Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['vai_tro'];
            $_SESSION['user_name'] = $user['ho_ten'];
            
            // Chuyển hướng tới trang chủ hoặc admin nếu là ADMIN
            if ($user['vai_tro'] === 'ADMIN') {
                header('Location: /admin');
            } else {
                header('Location: /');
            }
            exit();
        } else {
            // Xử lý lỗi đăng nhập
            header('Location: ' . LOGIN_URL . '?error=login_failed');
            exit();
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: /');
        exit();
    }
}
?>
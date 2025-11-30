<?php
// config/social_login.php - Thay thế bằng thông tin API thật của bạn

// Cấu hình Google
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET');
// Đường dẫn callback phải được đăng ký trong Google Console
define('GOOGLE_REDIRECT_URI', 'http://localhost/login/google-callback'); 

// Cấu hình Facebook
define('FB_CLIENT_ID', 'YOUR_FACEBOOK_CLIENT_ID');
define('FB_CLIENT_SECRET', 'YOUR_FACEBOOK_CLIENT_SECRET');
// Đường dẫn callback phải được đăng ký trong Facebook Developers
define('FB_REDIRECT_URI', 'http://localhost/login/facebook-callback'); 

// Link đến trang đăng nhập/đăng ký chính
define('LOGIN_URL', '/login');
?>
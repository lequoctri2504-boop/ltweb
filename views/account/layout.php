<?php
// views/account/layout.php - Khung sườn chung cho trang tài khoản
include __DIR__ . '/../layout/header.php'; 

// Xác định section hiện tại từ query string (VD: /account?section=orders)
$currentSection = $_GET['section'] ?? 'profile'; 
$user = $user ?? []; // Dữ liệu user

function isActive($section, $current) {
    return $section === $current ? 'active' : '';
}
?>

<div class="breadcrumb">
    <div class="container">
        <a href="/">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Tài khoản</span>
    </div>
</div>

<section class="account-page">
    <div class="container">
        <div class="account-layout">
            
            <div class="account-sidebar">
                <div class="user-info">
                    <div class="user-avatar"><i class="fas fa-user-circle"></i></div>
                    <h3><?= htmlspecialchars($user['ho_ten'] ?? 'Khách hàng') ?></h3>
                    <p><?= htmlspecialchars($user['email'] ?? '') ?></p>
                </div>
                
                <div class="account-menu">
                    <a href="/account" class="menu-item <?= isActive('profile', $currentSection) ?>" data-section="profile">
                        <i class="fas fa-user"></i> Thông tin cá nhân
                    </a>
                    <a href="/account?section=orders" class="menu-item <?= isActive('orders', $currentSection) ?>" data-section="orders">
                        <i class="fas fa-receipt"></i> Quản lý đơn hàng
                    </a>
                    <a href="/account?section=wishlist" class="menu-item <?= isActive('wishlist', $currentSection) ?>" data-section="wishlist">
                        <i class="far fa-heart"></i> Sản phẩm yêu thích
                    </a>
                    <a href="/logout" class="menu-item">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </div>
            </div>

            <div class="account-content">
                <?php if (isset($_SESSION['flash_message'])): ?>
                    <div class="alert alert-<?= $_SESSION['flash_message']['type'] ?? 'info' ?>">
                        <?= htmlspecialchars($_SESSION['flash_message']['message']) ?>
                    </div>
                    <?php unset($_SESSION['flash_message']); ?>
                <?php endif; ?>

                <?php 
                // Load nội dung tương ứng với section hiện tại
                if ($currentSection === 'orders') {
                    include __DIR__ . '/orders.php';
                } elseif ($currentSection === 'profile') {
                    include __DIR__ . '/profile.php';
                } else {
                    // Mặc định hoặc 404
                    include __DIR__ . '/profile.php';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<?php 
include __DIR__ . '/../layout/footer.php';
?>
<?php
// views/admin/layout/sidebar.php - Dùng nội dung từ admin.html
$activeAdmin = $_SESSION['admin_nav'] ?? 'dashboard'; 
?>
<div id="sidebar">
    <h4 class="text-center mb-4 text-white">⚙️ Admin Panel</h4>
    <a href="/admin" class="<?= $activeAdmin == 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="/admin/products" class="<?= $activeAdmin == 'products' ? 'active' : '' ?>">Sản phẩm</a>
    <a href="/admin/orders">Đơn hàng</a>
    <a href="/admin/customers">Khách hàng</a>
    <hr class="mx-3 border-secondary">
    <a href="/logout">Đăng xuất</a>
</div>
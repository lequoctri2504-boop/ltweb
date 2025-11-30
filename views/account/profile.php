<?php
// views/account/profile.php - Dùng bên trong views/account/layout.php
?>
<div id="profile" class="content-section active">
    <h2>Thông tin cá nhân</h2>
    
    <form action="/account/update" method="POST" class="profile-form">
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($user['ho_ten'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="tel" name="sdt" class="form-control" value="<?= htmlspecialchars($user['sdt'] ?? '') ?>">
        </div>
        
        <button type="submit" class="btn btn-primary mt-4">Cập nhật thông tin</button>
    </form>
    
    <h2 class="mt-5">Thay đổi mật khẩu</h2>
    <form action="/account/change-password" method="POST" class="password-form">
        <div class="mb-3">
            <label class="form-label">Mật khẩu cũ</label>
            <input type="password" name="old_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu mới</label>
            <input type="password" name="new_password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-secondary">Đổi mật khẩu</button>
    </form>
</div>
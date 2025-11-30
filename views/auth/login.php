<?php
// views/auth/login.php
// $googleUrl, $facebookUrl được truyền từ AuthController::showLogin()
?>
<section class="login-page container my-5">
    <div class="login-form">
        <h2>Đăng Nhập</h2>
        <form action="/login" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>

        <div class="divider">Hoặc đăng nhập với</div>
        
        <a href="<?= htmlspecialchars($googleUrl) ?>" class="btn btn-social btn-google">
            <i class="fab fa-google"></i> Đăng nhập bằng Google
        </a>
        
        <a href="<?= htmlspecialchars($facebookUrl) ?>" class="btn btn-social btn-facebook">
            <i class="fab fa-facebook-f"></i> Đăng nhập bằng Facebook
        </a>

        <div class="mt-3 text-center">
            <a href="/register">Chưa có tài khoản? Đăng ký ngay</a>
        </div>
    </div>
</section>
<?php
// views/product/checkout.php
// $cartItems, $subtotal, $discount, $total được truyền từ CartController::checkout()
include __DIR__ . '/../layout/header.php'; // Bắt đầu trang

// Lấy phần Header Checkout từ checkout.html
?>
<header class="header checkout-header">
    <div class="container">
        </div>
</header>

<section class="checkout-page">
    <div class="container">
        <form action="/checkout/process" method="POST" class="checkout-form-main">
            <div class="checkout-layout">
                <div class="checkout-form">
                    
                    <div class="form-section">
                        <h2><i class="fas fa-user"></i> Thông tin khách hàng</h2>
                        </div>

                    <div class="form-section">
                        <h2><i class="fas fa-map-marker-alt"></i> Địa chỉ giao hàng</h2>
                        </div>

                    <div class="form-section">
                        <h2><i class="fas fa-credit-card"></i> Phương thức thanh toán</h2>
                        </div>

                    <div class="form-section">
                        </div>
                </div>

                <div class="order-summary">
                    <h3>Đơn hàng của bạn</h3>
                    
                    <div class="order-items">
                        <?php foreach ($cartItems as $item): ?>
                        <div class="order-item">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                            <div class="order-item-info">
                                <h4><?= htmlspecialchars($item['name']) ?></h4>
                                <p><?= htmlspecialchars($item['variant']) ?> | Số lượng: <?= $item['quantity'] ?></p>
                            </div>
                            <div class="order-item-price"><?= number_format($item['price_new'] * $item['quantity'], 0, ',', '.') ?>₫</div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="voucher-section">
                        </div>

                    <div class="order-totals">
                        <div class="total-row">
                            <span>Tạm tính:</span>
                            <span><?= number_format($subtotal, 0, ',', '.') ?>₫</span>
                        </div>
                        <div class="total-row">
                            <span>Giảm giá:</span>
                            <span class="text-danger">-<?= number_format($discount, 0, ',', '.') ?>₫</span>
                        </div>
                        <div class="total-row">
                            <span>Phí vận chuyển:</span>
                            <span class="text-success">Miễn phí</span>
                        </div>
                        <div class="total-row grand-total">
                            <span>Tổng cộng:</span>
                            <span><?= number_format($total, 0, ',', '.') ?>₫</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-large">
                        <i class="fas fa-check-circle"></i> Hoàn tất đặt hàng
                    </button>

                    <div class="security-badges">
                        </div>
                </div>
            </div>
        </form>
    </div>
</section>

<footer class="footer">
    </footer>

<?php 
// Lưu ý: checkout.html có footer riêng, ta đóng thẻ body và html thủ công
// include __DIR__ . '/../layout/footer.php'; 
?>
<div class="toast" id="toast"></div>
<script src="/assets/js/main.js"></script>
</body>
</html>
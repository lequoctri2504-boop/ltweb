<?php
// views/product/cart.php
// $cartItems, $subtotal, $discount, $total được truyền từ CartController::index()
include __DIR__ . '/../layout/header.php'; // Bắt đầu trang

// Lấy phần Breadcrumb từ cart.html
?>
<div class="breadcrumb">
    <div class="container">
        <a href="/">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span>Giỏ hàng</span>
    </div>
</div>

<section class="cart-page">
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Giỏ hàng của bạn</h1>
        
        <div class="cart-layout">
            <div class="cart-items">
                
                <?php if (empty($cartItems)): ?>
                    <p class="text-center">Giỏ hàng của bạn đang trống.</p>
                <?php else: ?>
                    <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                        <div class="item-info">
                            <h3><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="item-variant"><?= htmlspecialchars($item['variant']) ?></p>
                            <div class="item-actions">
                                </div>
                        </div>
                        <div class="item-quantity">
                            <button class="qty-btn"><i class="fas fa-minus"></i></button>
                            <input type="number" value="<?= $item['quantity'] ?>" min="1">
                            <button class="qty-btn"><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="item-price">
                            <span class="price-current"><?= number_format($item['price_new'], 0, ',', '.') ?>₫</span>
                            <span class="price-original"><?= number_format($item['price_old'], 0, ',', '.') ?>₫</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>

            <div class="cart-summary">
                <h3>Thông tin đơn hàng</h3>
                
                <div class="summary-row">
                    <span>Tạm tính (<?= count($cartItems) ?> sản phẩm):</span>
                    <span><?= number_format($subtotal, 0, ',', '.') ?>₫</span>
                </div>
                <div class="summary-row">
                    <span>Giảm giá:</span>
                    <span class="text-danger">-<?= number_format($discount, 0, ',', '.') ?>₫</span>
                </div>
                <div class="summary-row">
                    <span>Phí vận chuyển:</span>
                    <span class="text-success">Miễn phí</span>
                </div>
                
                <div class="summary-total">
                    <span>Tổng cộng:</span>
                    <span class="total-price"><?= number_format($total, 0, ',', '.') ?>₫</span>
                </div>

                <a href="/checkout" class="btn btn-primary btn-block btn-large">
                    <i class="fas fa-credit-card"></i> Tiến hành thanh toán
                </a>
                <a href="/" class="btn btn-secondary btn-block">
                    <i class="fas fa-arrow-left"></i> Tiếp tục mua hàng
                </a>

                </div>
        </div>
        
        <div class="suggested-products">
            </div>
    </div>
</section>

<?php 
include __DIR__ . '/../layout/footer.php'; // Kết thúc trang
?>
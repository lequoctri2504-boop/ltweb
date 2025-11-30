<?php
// views/product/detail.php
// $product được truyền từ ProductController::detail()

include __DIR__ . '/../layout/header.php'; 

// Chuyển đổi giá sang định dạng VND
function formatVND($amount) {
    return number_format($amount, 0, ',', '.') . '₫';
}

$productData = $product;
?>

<div class="breadcrumb">
    <div class="container">
        <a href="/">Trang chủ</a>
        <i class="fas fa-chevron-right"></i>
        <span><?= htmlspecialchars($productData['ten']) ?></span>
    </div>
</div>

<section class="product-detail">
    <div class="container">
        <div class="detail-layout">
            
            <div class="product-gallery">
                <div class="main-image">
                    <img src="/assets/images/<?= htmlspecialchars($productData['hinh_anh']) ?>" alt="<?= htmlspecialchars($productData['ten']) ?>" id="mainImg">
                    <button class="zoom-btn"><i class="fas fa-search-plus"></i></button>
                </div>
                <div class="thumbnail-list">
                    <img class="thumb-img active" src="/assets/images/<?= htmlspecialchars($productData['hinh_anh']) ?>">
                    <img class="thumb-img" src="https://via.placeholder.com/80?text=View+2">
                    <img class="thumb-img" src="https://via.placeholder.com/80?text=View+3">
                </div>
            </div>

            <div class="product-detail-info">
                <h1 id="product-title"><?= htmlspecialchars($productData['ten']) ?></h1>
                
                <div class="product-meta">
                    <div class="product-rating" id="product-rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span>(234 đánh giá)</span>
                    </div>
                    <span>| Mã SP: ABC001</span>
                </div>

                <div class="price-section">
                    <div class="main-price">
                        <span class="price-new" id="product-price"><?= formatVND($productData['gia_new']) ?></span>
                        <span class="price-old" id="product-old-price"><?= formatVND($productData['gia_old']) ?></span>
                        <span class="discount-badge">-15%</span>
                    </div>
                </div>

                <div class="option-group">
                    <label>Màu sắc: <span class="selected-option text-danger" id="selected-color"><?= htmlspecialchars($productData['mau_sac'][0]) ?></span></label>
                    <div class="color-options">
                        <?php foreach ($productData['mau_sac'] as $color): ?>
                            <button class="color-btn <?= $color === $productData['mau_sac'][0] ? 'active' : '' ?>" 
                                    style="background-color: <?= $color == 'Titan Đen' ? '#333' : ($color == 'Titan Tu Nhien' ? '#C2B280' : '#457997') ?>;"
                                    data-color="<?= htmlspecialchars($color) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="option-group">
                    <label>Dung lượng:</label>
                    <div class="storage-options">
                        <?php foreach ($productData['dung_luong'] as $storage): ?>
                            <button class="storage-btn <?= $storage === '256GB' ? 'active' : '' ?>">
                                <strong><?= htmlspecialchars($storage) ?></strong>
                                <span>+0₫</span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="promotions-box">
                    <h3>Khuyến Mãi Đặc Biệt</h3>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> Trả góp 0% qua thẻ tín dụng.</li>
                        <li><i class="fas fa-check-circle"></i> Tặng PMH 500k khi mua kèm phụ kiện.</li>
                    </ul>
                </div>
                
                <div class="purchase-actions">
                    <div class="quantity-selector item-quantity">
                        <button class="qty-btn" type="button"><i class="fas fa-minus"></i></button>
                        <input type="number" value="1" min="1" max="100">
                        <button class="qty-btn" type="button"><i class="fas fa-plus"></i></button>
                    </div>
                    <button class="btn btn-primary btn-large btn-cart btn-cart-detail" type="button" style="flex: 1;">
                        <i class="fas fa-shopping-cart"></i> Mua ngay
                    </button>
                    <button class="btn-wishlist" type="button"><i class="far fa-heart"></i></button>
                </div>
                
                <div class="policies">
                    </div>
            </div>
        </div>

        <div class="product-tabs">
            <div class="tab-nav">
                <button class="tab-btn active" data-tab="description">Mô tả chi tiết</button>
                <button class="tab-btn" data-tab="specs">Thông số kỹ thuật</button>
                <button class="tab-btn" data-tab="reviews">Đánh giá (15)</button>
            </div>
            
            <div id="description" class="tab-content active description-content">
                <h3><?= htmlspecialchars($productData['ten']) ?></h3>
                <p><?= htmlspecialchars($productData['mo_ta_ngan']) ?></p>
                </div>
            
            <div id="specs" class="tab-content">
                <table class="specs-table">
                    <tr><td>Màn hình</td><td>OLED 6.7 inch, 120Hz</td></tr>
                    <tr><td>Chip</td><td>A17 Bionic</td></tr>
                    <tr><td>Camera sau</td><td>48MP + 12MP + 12MP</td></tr>
                    <tr><td>Pin</td><td>4422 mAh</td></tr>
                </table>
            </div>
            
            <div id="reviews" class="tab-content">
                <div class="reviews-summary">...</div>
                <div class="review-list">...</div>
            </div>
        </div>
    </div>
</section>

<?php 
include __DIR__ . '/../layout/footer.php'; 
?>
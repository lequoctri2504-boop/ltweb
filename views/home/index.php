<?php
// views/home/index.php - Được include giữa header.php và footer.php
// Biến $products (danh sách SP) đã được truyền từ ProductController::index()

// Lấy phần body chính của index.html (từ sau <header> đến trước <footer>)
?>
<section class="banner-slider">
    </section>

<section class="flash-sale container my-4">
    <h2>⚡️ Flash Sale</h2>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
        <div class="product-card">
            <a href="/product/<?= htmlspecialchars($product['slug']) ?>">
                <img src="/assets/images/<?= htmlspecialchars($product['hinh_anh_mac_dinh']) ?>" alt="<?= htmlspecialchars($product['ten']) ?>">
                <h3><?= htmlspecialchars($product['ten']) ?></h3>
            </a>
            <div class="price">
                <span class="current-price"><?= number_format($product['gia_thap_nhat'], 0, ',', '.') ?>₫</span>
                <span class="old-price"><?= number_format($product['gia_cao_nhat'], 0, ',', '.') ?>₫</span>
            </div>
            <div class="actions">
                <button class="btn btn-cart" data-id="<?= $product['id'] ?>"><i class="fas fa-shopping-cart"></i></button>
                <button class="btn btn-detail">Chi tiết</button>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
</section>
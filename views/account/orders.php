<?php
// views/account/orders.php - Dùng bên trong views/account/layout.php
// $orders được truyền từ AccountController::index()
?>
<div id="orders" class="content-section active">
    <h2>Quản lý đơn hàng</h2>
    
    <div class="orders-list">
        <?php if (empty($orders)): ?>
            <p class="text-center">Bạn chưa có đơn hàng nào.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <strong>Mã đơn: #<?= htmlspecialchars($order['ma']) ?></strong> 
                            <span class="order-date">| Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['ngay_dat'])) ?></span>
                        </div>
                        <span class="order-status status-<?= strtolower($order['trang_thai']) ?>">
                            <?= $order['trang_thai'] === 'HOAN_THANH' ? 'Hoàn thành' : ($order['trang_thai'] === 'DANG_GIAO' ? 'Đang giao' : 'Đang xử lý') ?>
                        </span>
                    </div>
                    <div class="order-body">
                        <div class="order-product">
                            <img src="https://via.placeholder.com/80?text=SP" alt="Product">
                            <div class="order-product-info">
                                <h4>Tên sản phẩm (Giả lập)</h4>
                                <p>Số lượng: 1</p>
                            </div>
                            <div class="order-product-price"><?= number_format($order['tong_tien'], 0, ',', '.') ?>₫</div>
                        </div>
                    </div>
                    <div class="order-footer">
                        <div class="order-total">
                            Tổng tiền: <strong><?= number_format($order['tong_tien'], 0, ',', '.') ?>₫</strong>
                        </div>
                        <div class="order-actions">
                            <button class="btn btn-sm btn-info">Xem chi tiết</button>
                            <?php if ($order['trang_thai'] === 'DANG_XU_LY'): ?>
                                <button class="btn btn-sm btn-danger">Hủy đơn</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
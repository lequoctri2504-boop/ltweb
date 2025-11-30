<?php
// views/admin/order/list.php
// $orders được truyền từ AdminController::orders()
?>
<div id="orders" class="section active">
    <h3 class="mb-4">Quản lý đơn hàng</h3>

    <table class="table table-bordered table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Người nhận</th>
                <th>Tổng tiền</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" class="text-center">Chưa có đơn hàng nào.</td></tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= htmlspecialchars($order['ma']) ?></td>
                    <td><?= htmlspecialchars($order['ten_khach_hang'] ?? 'Khách vãng lai') ?></td>
                    <td><?= htmlspecialchars($order['ten_nguoi_nhan']) ?></td>
                    <td><?= number_format($order['tong_tien'], 0, ',', '.') ?>₫</td>
                    <td><?= date('d/m/Y', strtotime($order['ngay_dat'])) ?></td>
                    <td>
                        <?php 
                        $statusClass = [
                            'DANG_XU_LY' => 'bg-warning',
                            'DANG_GIAO' => 'bg-info',
                            'HOAN_THANH' => 'bg-success',
                            'HUY' => 'bg-danger'
                        ];
                        $statusText = [
                            'DANG_XU_LY' => 'Đang xử lý',
                            'DANG_GIAO' => 'Đang giao',
                            'HOAN_THANH' => 'Hoàn thành',
                            'HUY' => 'Đã hủy'
                        ];
                        ?>
                        <span class="badge <?= $statusClass[$order['trang_thai']] ?? 'bg-secondary' ?>">
                            <?= $statusText[$order['trang_thai']] ?? 'Không xác định' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
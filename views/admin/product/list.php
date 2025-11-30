<?php
// views/admin/product/list.php - Nội dung chính của trang quản lý SP
// Biến $products được truyền từ AdminProductController::index()
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Quản lý Sản phẩm</h1>
    <button class="btn btn-success" onclick="window.location.href='/admin/products/add'">
        <i class="fas fa-plus"></i> Thêm mới
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá thấp nhất</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" class="text-center">Không có sản phẩm nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td><img src="/assets/images/<?= htmlspecialchars($product['hinh_anh_mac_dinh']) ?>" width="50" height="50" style="object-fit: cover;"></td>
                        <td><?= htmlspecialchars($product['ten']) ?></td>
                        <td><?= number_format($product['gia_thap_nhat'], 0, ',', '.') ?>₫</td>
                        <td><span class="badge bg-success">Đang bán</span></td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="openEditModal(<?= $product['id'] ?>)">Sửa</button>
                            <a href="/admin/products/delete?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
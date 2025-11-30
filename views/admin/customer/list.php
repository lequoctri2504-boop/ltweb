<?php
// views/admin/customer/list.php
// $customers được truyền từ AdminController::customers()
?>
<div id="customers" class="section active">
    <h3 class="mb-4">Danh sách khách hàng</h3>

    <table class="table table-striped table-bordered table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Hành động</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($customers)): ?>
                <tr><td colspan="5" class="text-center">Chưa có khách hàng nào.</td></tr>
            <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['id']) ?></td>
                    <td><?= htmlspecialchars($customer['ho_ten']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                    <td><?= htmlspecialchars($customer['sdt'] ?? 'Chưa cập nhật') ?></td>
                    <td>
                        <button class="btn btn-sm btn-info">Chi tiết</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
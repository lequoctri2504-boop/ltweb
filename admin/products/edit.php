<?php
// views/admin/product/edit.php
// $productEdit (Dữ liệu SP cần sửa) được truyền từ controller
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Sửa Sản phẩm: iPhone 15 Pro Max</h1>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/products/edit/1" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="ten" class="form-control" value="iPhone 15 Pro Max" required>
                </div>
                </div>
            
            <hr>
            <h5>Quản lý Biến thể (Giá, Màu, Dung lượng)</h5>
            <div class="alert alert-info">Hiện tại đang sửa sản phẩm ID: 1.</div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="/admin/products" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary">Cập nhật Sản phẩm</button>
            </div>
        </form>
    </div>
</div>
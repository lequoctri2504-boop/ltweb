<?php
// views/admin/product/add.php
// $pageTitle được truyền từ controller
// Cần include các Model cần thiết nếu cần (ví dụ: ThuongHieu Model)
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Thêm Sản phẩm mới</h1>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="/admin/products/add" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="ten" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Slug (URL)</label>
                    <input type="text" name="slug" class="form-control" placeholder="iphone-15-pro-max">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Thương hiệu</label>
                    <select name="thuong_hieu_id" class="form-control">
                        <option value="1">Apple</option>
                        <option value="2">Samsung</option>
                        <option value="3">Xiaomi</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Giá (Giá mặc định hoặc Giá thấp nhất của biến thể)</label>
                    <input type="number" name="gia" class="form-control" placeholder="29990000">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tồn kho</label>
                    <input type="number" name="ton_kho" class="form-control" placeholder="100">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh chính (Mặc định)</label>
                <input type="file" name="hinh_anh_mac_dinh" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả ngắn</label>
                <textarea name="mo_ta_ngan" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Mô tả chi tiết</label>
                <textarea name="mo_ta_day_du" class="form-control" rows="6"></textarea>
            </div>
            
            <hr>
            <h5>Quản lý Biến thể (Giá, Màu, Dung lượng)</h5>
            <div class="alert alert-info">Chức năng quản lý biến thể phức tạp hơn, cần dùng JavaScript hoặc cấu trúc Model riêng biệt.</div>


            <div class="d-flex justify-content-between mt-4">
                <a href="/admin/products" class="btn btn-secondary">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu Sản phẩm</button>
            </div>
        </form>
    </div>
</div>
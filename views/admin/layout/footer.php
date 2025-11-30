<?php
// views/admin/layout/footer.php - Chứa các modal và script cuối cùng
?>
    </div> <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5>Thêm sản phẩm</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label>Tên sản phẩm</label><input class="form-control mb-2">
                    <label>Giá</label><input type="number" class="form-control mb-2">
                    <label>Hãng</label><select class="form-control mb-2"><option>Apple</option></select>
                    <label>Ảnh</label><input type="file" class="form-control">
                </div>
                <div class="modal-footer"><button class="btn btn-success">Lưu</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5>Sửa sản phẩm</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label>Tên sản phẩm</label><input class="form-control mb-2" value="iPhone 15 Pro Max">
                    <label>Giá</label><input type="number" class="form-control mb-2" value="29990000">
                    <label>Hãng</label><select class="form-control mb-2"><option selected>Apple</option></select>
                    <label>Chọn ảnh mới</label><input type="file" class="form-control">
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Cập nhật</button></div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Hàm này không cần thiết nếu ta dùng PHP routing
        function showSection(id) { 
            // document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
            // document.getElementById(id).classList.add("active");
            // document.querySelectorAll("#sidebar a").forEach(a => a.classList.remove("active"));
            // event.target.classList.add("active");
        }

        function openAddModal() {
            new bootstrap.Modal(document.getElementById('addModal')).show();
        }

        function openEditModal() {
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>

</body>
</html>
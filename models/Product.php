<?php
// models/Product.php
require_once 'BaseModel.php';

class Product extends BaseModel {
    protected $table = 'san_pham';

    public function __construct() {
        parent::__construct();
    }

    // Lấy danh sách sản phẩm nổi bật (bao gồm biến thể giá thấp nhất)
    public function getFeaturedProducts() {
        $sql = "
            SELECT 
                sp.id, sp.ten, sp.slug, sp.hinh_anh_mac_dinh, 
                MIN(bt.gia) AS gia_thap_nhat, 
                MAX(bt.gia_so_sanh) AS gia_cao_nhat
            FROM san_pham sp
            INNER JOIN bien_the_san_pham bt ON sp.id = bt.san_pham_id
            WHERE sp.hien_thi = 1 AND bt.dang_ban = 1 AND sp.deleted_at IS NULL
            GROUP BY sp.id
            ORDER BY sp.created_at DESC
            LIMIT 8
        ";
        $result = $this->db->query($sql);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    
    public function createProduct($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (ten, slug, thuong_hieu_id, mo_ta_ngan, mo_ta_day_du, hinh_anh_mac_dinh) VALUES (?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) return false;

        $stmt->bind_param(
            "sissss",
            $data['ten'],
            $data['slug'],
            $data['thuong_hieu_id'],
            $data['mo_ta_ngan'],
            $data['mo_ta_day_du'],
            $data['hinh_anh_mac_dinh']
        );

        $result = $stmt->execute();
        return $result ? $this->db->insert_id : false;
    }

    /**
     * Cập nhật sản phẩm.
     */
    public function updateProduct($id, $data) {
        // Cần xây dựng chuỗi SET và bind_param linh hoạt hơn cho các trường update
        $sql = "UPDATE {$this->table} SET ten = ?, mo_ta_ngan = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) return false;
        
        $stmt->bind_param("ssi", $data['ten'], $data['mo_ta_ngan'], $id);
        
        return $stmt->execute();
    }

    /**
     * Xóa mềm (Soft Delete) sản phẩm.
     */
    public function deleteProduct($id) {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        
        if (!$stmt) return false;
        
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}
?>
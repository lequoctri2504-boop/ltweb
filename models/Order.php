<?php
// models/Order.php
require_once 'BaseModel.php';

class Order extends BaseModel {
    protected $table = 'don_hang';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Lấy danh sách đơn hàng với thông tin người dùng.
     * @return array Danh sách đơn hàng
     */
    public function getOrdersWithCustomer() {
        $sql = "
            SELECT 
                dh.id, dh.ma, dh.tong_tien, dh.ngay_dat, dh.trang_thai, dh.ten_nguoi_nhan,
                nd.ho_ten AS ten_khach_hang
            FROM don_hang dh
            LEFT JOIN nguoi_dung nd ON dh.nguoi_dung_id = nd.id
            WHERE dh.deleted_at IS NULL
            ORDER BY dh.ngay_dat DESC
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
    
    // Thêm hàm updateStatus, getOrderDetail, v.v.
}
?>
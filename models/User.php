<?php
// models/User.php
require_once 'BaseModel.php';

class User extends BaseModel {
    protected $table = 'nguoi_dung';

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ? AND deleted_at IS NULL");
        if (!$stmt) return null;
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function createUser($ho_ten, $email, $mat_khau) {
        $hashed_password = password_hash($mat_khau, PASSWORD_DEFAULT);
        $vai_tro = 'KHACH_HANG'; 
        
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (ho_ten, email, mat_khau, vai_tro) VALUES (?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ssss", $ho_ten, $email, $hashed_password, $vai_tro);
        $result = $stmt->execute();
        return $result ? $this->db->insert_id : false;
    }

    // Hàm thêm user khi đăng nhập qua Social (không cần mật khẩu)
    public function createUserFromSocial($ho_ten, $email, $provider, $social_id) {
        $vai_tro = 'KHACH_HANG'; 
        // Trong trường hợp này, ta giả định social_id được lưu ở một cột khác hoặc không lưu.
        // Cần thêm cột `social_provider`, `social_id` vào DB. 
        // Với cấu trúc hiện tại, ta lưu mật khẩu là chuỗi ngẫu nhiên (hoặc NULL nếu cho phép).
        $random_pass = 'SOCIAL_USER_' . bin2hex(random_bytes(8)); 
        
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (ho_ten, email, mat_khau, vai_tro) VALUES (?, ?, ?, ?)");
        if (!$stmt) return false;
        $stmt->bind_param("ssss", $ho_ten, $email, $random_pass, $vai_tro);
        $result = $stmt->execute();
        return $result ? $this->db->insert_id : false;
    }
    public function getAllCustomers() {
        $sql = "SELECT id, ho_ten, email, sdt FROM {$this->table} WHERE vai_tro = 'KHACH_HANG' AND deleted_at IS NULL ORDER BY id ASC";
        $result = $this->db->query($sql);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
}
?>
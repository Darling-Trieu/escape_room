<?php
require_once __DIR__ . '/../db.php';

/**
 * Kiểm tra đăng nhập
 * @param string $email Email hoặc Tên đăng nhập
 * @param string $password Mật khẩu người dùng nhập vào
 * @return array|false Trả về mảng thông tin user nếu thành công, false nếu thất bại
 */
function check_login($email, $password) {
    // Truy vấn lấy user theo email
    $sql = "SELECT * FROM users WHERE email = ?";
    $user = pdo_query_one($sql, $email);
    
    if ($user) {
        // Kiểm tra mật khẩu
        // Ưu tiên sử dụng password_verify() nếu bạn đã mã hóa mật khẩu khi đăng ký bằng password_hash()
        if (password_verify($password, $user['password'])) {
            return $user;
        } 
        // Fallback: Nếu mật khẩu trong DB chưa được mã hóa (chỉ dùng cho mục đích dev/test)
        else if ($password === $user['password']) {
            return $user;
        }
    }
    
    return false;
}

/**
 * Lấy thông tin chi tiết của user theo ID
 * @param int $id ID của user
 * @return array Mảng thông tin chi tiết
 */
function get_user_by_id($id) {
    $sql = "SELECT * FROM users WHERE id = ?";
    return pdo_query_one($sql, $id);
}

/**
 * Kiểm tra email tồn tại (dùng cho tính năng quên mật khẩu / đăng ký)
 * @param string $email
 * @return bool True nếu tồn tại, False nếu chưa
 */
function check_email_exists($email) {
    $sql = "SELECT count(*) FROM users WHERE email = ?";
    $count = pdo_query_value($sql, $email);
    return $count > 0;
}
?>

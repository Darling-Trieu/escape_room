<?php
require_once __DIR__ . '/../db.php';

/**
 * Đăng ký tài khoản người dùng mới
 * @param string $name Họ tên người dùng
 * @param string $email Địa chỉ email
 * @param string $password Mật khẩu (chưa mã hóa)
 * @return int|string ID của user vừa được tạo
 */
function register_user($name, $email, $password) {
    // Mã hóa mật khẩu trước khi lưu vào database
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Mặc định role = 0 (người dùng thường)
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 0)";
    return pdo_execute($sql, $name, $email, $hashed_password);
}
?>

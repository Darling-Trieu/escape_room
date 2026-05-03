<?php
require_once __DIR__ . '/../db.php';

/**
 * Cập nhật mật khẩu mới cho user dựa vào email
 * @param string $email
 * @param string $new_password Mật khẩu mới chưa mã hóa
 * @return void
 */
function update_password($email, $new_password) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE email = ?";
    pdo_execute($sql, $hashed_password, $email);
}
?>

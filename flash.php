<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Lưu thông báo vào session
function set_flash($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

// Lấy thông báo ra và xóa ngay lập tức (Flash)
function get_flash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}
?>
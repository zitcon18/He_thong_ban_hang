<?php
header("Content-Type: application/json");

// Bắt đầu phiên làm việc
session_start();

// Xóa tất cả các biến session
$_SESSION = array();


if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hủy session
session_destroy();

// Trả về phản hồi
echo json_encode(["message" => "Đăng xuất thành công", "success" => true]);
?>
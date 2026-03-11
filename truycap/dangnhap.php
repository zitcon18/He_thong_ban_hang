<?php
header("Content-Type: application/json");
include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->Email) || !isset($data->MatKhau)) {
    echo json_encode(["message" => "Vui lòng cung cấp đầy đủ thông tin: Email, MatKhau.", "success" => false]);
    exit();
}

// Lấy dữ liệu từ client
$Email = $data->Email;
$MatKhau = $data->MatKhau;

// Kiểm tra người dùng trong CSDL
$stmt = $conn->prepare("SELECT * FROM nguoidung WHERE Email = ?");
$stmt->bind_param("s", $Email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // So sánh mật khẩu bằng password_verify
    if (password_verify($MatKhau, $user['MatKhau'])) {
        // Loại bỏ mật khẩu trước khi trả về client
        unset($user['MatKhau']);

        echo json_encode([
            "message" => "Đăng nhập thành công",
            "success" => true,
            "user" => $user
        ]);
    } else {
        echo json_encode(["message" => "Mật khẩu không chính xác.", "success" => false]);
    }
} else {
    echo json_encode(["message" => "Tài khoản không tồn tại.", "success" => false]);
}

$conn->close();
?>
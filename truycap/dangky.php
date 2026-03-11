<?php
header("Content-Type: application/json");
include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->Email) || !isset($data->MatKhau) || !isset($data->Ten)) {
    echo json_encode(["message" => "Vui lòng cung cấp đầy đủ thông tin: Email, MatKhau, Ten.", "success" => false]);
    exit();
}

// Lấy dữ liệu từ client
$Email = $data->Email;
$MatKhau = $data->MatKhau;
$Ten = $data->Ten;
$Level = isset($data->Level) ? $data->Level : 3; // Mặc định Level = 3

// Mã hóa mật khẩu
$hashed_password = password_hash($MatKhau, PASSWORD_DEFAULT);

// Kiểm tra Email đã tồn tại chưa
$check_stmt = $conn->prepare("SELECT * FROM nguoidung WHERE Email = ?");
$check_stmt->bind_param("s", $Email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo json_encode(["message" => "Email này đã được sử dụng.", "success" => false]);
    exit();
}

// Thêm người dùng mới vào database
$stmt = $conn->prepare("INSERT INTO nguoidung (Email, MatKhau, Ten, Level) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $Email, $hashed_password, $Ten, $Level);

if ($stmt->execute()) {
    echo json_encode(["message" => "Đăng ký thành công", "success" => true]);
} else {
    echo json_encode(["message" => "Lỗi: " . $stmt->error, "success" => false]);
}

$conn->close();
?>
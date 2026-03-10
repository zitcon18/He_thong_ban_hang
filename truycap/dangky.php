<?php
header("Content-Type: application/json");
include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->Email) || !isset($data->MatKhau) || !isset($data->Ten)) {
    echo json_encode(["message" => "Vui lòng cung cấp đầy đủ thông tin: Email, MatKhau, Ten.", "success" => false]);
    exit();
}

// Lấy dữ liệu từ client
$Email = $conn->real_escape_string($data->Email);
$MatKhau = $conn->real_escape_string($data->MatKhau);
$Ten = $conn->real_escape_string($data->Ten);
$Level = isset($data->Level) ? $conn->real_escape_string($data->Level) : 0; // Mặc định Level = 0

// Mã hóa mật khẩu
$hashed_password = password_hash($MatKhau, PASSWORD_DEFAULT);

// Kiểm tra Email đã tồn tại chưa
$check_sql = "SELECT * FROM nguoidung WHERE Email = '$Email'";
$check_result = $conn->query($check_sql);

if ($check_result->num_rows > 0) {
    echo json_encode(["message" => "Email này đã được sử dụng.", "success" => false]);
    exit();
}

// Thêm người dùng mới vào database
$sql = "INSERT INTO nguoidung (Email, MatKhau, Ten, Level) VALUES ('$Email', '$hashed_password', '$Ten', '$Level')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Đăng ký thành công", "success" => true]);
} else {
    echo json_encode(["message" => "Lỗi: " . $conn->error, "success" => false]);
}

$conn->close();
?>
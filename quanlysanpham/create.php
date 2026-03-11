<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"));

$TenSP = $data->TenSP;
$Gia = $data->Gia;
$TongSL = isset($data->TongSL) ? $data->TongSL : 0; // Số lượng tồn kho
$TrangThai = isset($data->TrangThai) ? $data->TrangThai : 1; // 1 = Còn hàng

$stmt = $conn->prepare("INSERT INTO sanpham (TenSP, Gia, TongSL, TrangThai) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssii", $TenSP, $Gia, $TongSL, $TrangThai);

if ($stmt->execute()) {
    echo json_encode(["message" => "Thêm sản phẩm thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
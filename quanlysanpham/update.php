<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;
$TenSP = $data->TenSP;
$Gia = $data->Gia;
$TongSL = isset($data->TongSL) ? $data->TongSL : 0; // Thêm cột Tổng Số Lượng
$TrangThai = isset($data->TrangThai) ? $data->TrangThai : 1; // 1: Còn hàng, 2: Hết hàng

$stmt = $conn->prepare("UPDATE sanpham SET TenSP=?, Gia=?, TongSL=?, TrangThai=? WHERE ID=?");
$stmt->bind_param("ssiis", $TenSP, $Gia, $TongSL, $TrangThai, $ID);

if ($stmt->execute()) {
    echo json_encode(["message" => "Cập nhật thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
<?php

header("Content-Type: application/json");

include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

$TenKH = $data->TenKH;
$DiaChi = $data->DiaChi;
$SDT = $data->SDT;

$sql = "INSERT INTO khachhang (TenKH, DiaChi, SDT)
VALUES ('$TenKH','$DiaChi','$SDT')";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Thêm khách hàng thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
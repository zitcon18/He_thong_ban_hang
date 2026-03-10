<?php

header("Content-Type: application/json");

include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;
$TenKH = $data->TenKH;
$DiaChi = $data->DiaChi;
$SDT = $data->SDT;


$sql = "UPDATE khachhang 
SET TenKH = '$TenKH', DiaChi = '$DiaChi', SDT = '$SDT' 
WHERE ID = '$ID'";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Cập nhật khách hàng thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();


?>
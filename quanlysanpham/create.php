<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"));

$TenSP = $data->TenSP;
$Gia = $data->Gia;

$sql = "INSERT INTO sanpham (TenSP, Gia)
VALUES ('$TenSP','$Gia')";

if($conn->query($sql)){
    echo json_encode(["message"=>"Thêm sản phẩm thành công"]);
}else{
    echo json_encode(["message"=>"Lỗi"]);
}

$conn->close();

?>
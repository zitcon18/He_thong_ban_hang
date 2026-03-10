<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;
$TenSP = $data->TenSP;
$Gia = $data->Gia;

$sql = "UPDATE sanpham
SET TenSP='$TenSP', Gia='$Gia'
WHERE ID='$ID'";

if($conn->query($sql)){
    echo json_encode(["message"=>"Cập nhật thành công"]);
}else{
    echo json_encode(["message"=>"Lỗi"]);
}

$conn->close();

?>
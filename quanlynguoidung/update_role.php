<?php
include '../connect.php';

$data = json_decode(file_get_contents("php://input"));

if(!$data){
    echo json_encode([
        "success" => false,
        "message" => "Khong co du lieu"
    ]);
    exit();
}

$id = $data->ID ?? '';
$level = $data->Level ?? '';

if($id == '' || $level == ''){
    echo json_encode([
        "success" => false,
        "message" => "Thieu du lieu"
    ]);
    exit();
}

$sql = "UPDATE nguoidung SET Level='$level' WHERE ID='$id'";

if($conn->query($sql)){
    echo json_encode([
        "success" => true,
        "message" => "Cap quyen thanh cong"
    ]);
}else{
    echo json_encode([
        "success" => false,
        "message" => "Loi cap quyen"
    ]);
}
?>
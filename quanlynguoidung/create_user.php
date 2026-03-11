<?php
include '../connect.php';

$data = json_decode(file_get_contents("php://input"));

if(!$data){
    echo json_encode([
        "success"=>false,
        "message"=>"Khong co du lieu gui len"
    ]);
    exit();
}

$ten = $data->Ten ?? '';
$email = $data->Email ?? '';
$password = $data->MatKhau ?? '';
$level = $data->Level ?? '';

if($ten=='' || $email=='' || $password==''){
    echo json_encode([
        "success"=>false,
        "message"=>"Thieu du lieu"
    ]);
    exit();
}

$hashPassword = password_hash($password,PASSWORD_DEFAULT);

$sql = "INSERT INTO nguoidung (Ten,Email,MatKhau,Level)
        VALUES ('$ten','$email','$hashPassword','$level')";

if($conn->query($sql)){
    echo json_encode([
        "success"=>true,
        "message"=>"Tao user thanh cong"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "message"=>"Loi database"
    ]);
}
?>
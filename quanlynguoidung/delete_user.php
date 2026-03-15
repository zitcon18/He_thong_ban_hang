<?php
  include '../connect.php';
  
  $data = json_decode(file_get_contents("php://input"));

  if(!$data){
    echo json_encode([
        "success" => false,
        "message" => "Khong co du lieu gui len"
    ]);
    exit();
  }

  $id = $data->ID ?? '';
  if($id == ''){
    echo json_encode([
      "success" => false,
      "message" => "Thieu ID user"
    ]);
    exit();
  }

  $sql = "DELETE FROM nguoidung WHERE ID='$id' ";
  if($conn->query($sql)){
    echo json_encode([
        "success" => true,
        "messega" => "Xoa nguoi dung thanh cong"
    ]);
  }
  else{
    echo json_encode([
      "success" => false,
      "messega" => "Loi khi xoa nguoi dung"
    ]);
  }

?>
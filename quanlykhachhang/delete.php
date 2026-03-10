<?php

header("Content-Type: application/json");

include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;

$sql = "DELETE FROM khachhang WHERE ID = '$ID'";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Xóa khách hàng thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;

$stmt = $conn->prepare("UPDATE sanpham SET TrangThai=0 WHERE ID=?");
$stmt->bind_param("s", $ID);

if ($stmt->execute()) {
    echo json_encode(["message" => "Xóa thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
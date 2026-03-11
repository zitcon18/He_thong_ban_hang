<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$ID = $data['ID'];

// Kiểm tra quyền Admin
session_start();
if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] != 1) {
    echo json_encode(["messagge" => "Tài khoản của bạn không có quyền xóa đơn hàng"]);
    exit;
}

// Xóa chi tiết đơn hàng
$stmt_ct = $conn->prepare("DELETE FROM chitietdonhang WHERE ID_DonHang = ?");
$stmt_ct->bind_param("i", $ID);
$stmt_ct->execute();

// Xóa đơn hàng
$stmt = $conn->prepare("DELETE FROM donhang WHERE ID = ?");
$stmt->bind_param("i", $ID);

if ($stmt->execute()) {
    echo json_encode(["message" => "Xóa thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
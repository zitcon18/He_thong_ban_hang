<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$ID = $data['ID'];
$ID_KhachHang = $data['ID_KhachHang'];
$sanpham = $data['sanpham'];

// Kiểm tra tài khoản có quyền sửa đơn(Admin, Manager)
session_start();
//$_SESSION['user_level'] = 1;
if (!isset($_SESSION['user_level']) || $_SESSION['user_level'] == 3) {
    echo json_encode(["messagge" => "Tài khoản của bạn không có quyền sửa đơn hàng"]);
    exit;
}

// Tính tổng tiền mới
$TongTien = 0;
foreach ($sanpham as $sp) {
    $TongTien += $sp['SoLuong'] * $sp['DonGia'];
}

// Cập nhật đơn hàng
$stmt = $conn->prepare("UPDATE donhang SET TongTien = ?, ID_KhachHang = ? WHERE ID = ?");
$stmt->bind_param("dii", $TongTien, $ID_KhachHang, $ID);
$success = $stmt->execute();

// Xóa chi tiết đơn cũ
$stmt_del = $conn->prepare("DELETE FROM chitietdonhang WHERE ID_DonHang = ?");
$stmt_del->bind_param("i", $ID);
$stmt_del->execute();

// Thêm chi tiết đơn mới
$stmt_ct = $conn->prepare("INSERT INTO chitietdonhang (ID_DonHang, ID_SanPham, TenSP, SoLuong, DonGia) VALUES (?, ?, ?, ?, ?)");
foreach ($sanpham as $sp) {
    $stmt_ct->bind_param("iisid", $ID, $sp['ID_SanPham'], $sp['TenSP'], $sp['SoLuong'], $sp['DonGia']);
    $stmt_ct->execute();
}

if ($success) {
    echo json_encode(["message" => "Cập nhật thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
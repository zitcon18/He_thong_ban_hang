<?php

header("Content-Type: application/json");

include "connect.php";

$data = json_decode(file_get_contents("php://input"),true);

if (!$data || !isset($data['ID_KhachHang']) || !isset($data['sanpham'])) {
    echo json_encode(["message" => "Dữ liệu không hợp lệ"]);
    exit;
}


$ID_KhachHang = $data['ID_KhachHang'];
$sanpham_list = $data['sanpham'];

$TongTien = 0;
foreach($sanpham_list as $sp){
    $TongTien += $sp['SoLuong']*$sp['DonGia'];
}

$NgayDat = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO donhang (NgayDat, TongTien, ID_KhachHang) VALUES (?, ?, ?)");
$stmt->bind_param("sdi", $NgayDat, $TongTien, $ID_KhachHang);
$stmt->execute();
$ID_DonHang = $stmt->insert_id;

$stmt_ct = $conn->prepare("INSERT INTO chitietdonhang (ID_DonHang, ID_SanPham, SoLuong, DonGia) VALUES (?, ?, ?, ?)");
foreach($sanpham_list as $sp){
    $stmt_ct->bind_param("iiid", $ID_DonHang, $sp['ID_SanPham'], $sp['SoLuong'], $sp['DonGia']);
    $stmt_ct->execute();
}

if($stmt->affected_rows > 0){
    echo json_encode(["message"=>"Tạo đơn hàng thành công"]);
}else{
    echo json_encode(["message"=>"Lỗi"]);
}

$conn->close();

?>
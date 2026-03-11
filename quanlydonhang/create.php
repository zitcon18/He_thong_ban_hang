<?php

header("Content-Type: application/json");

include "../connect.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['ID_KhachHang']) || !isset($data['sanpham'])) {
    echo json_encode(["message" => "Dữ liệu không hợp lệ"]);
    exit;
}


$ID_KhachHang = $data['ID_KhachHang'];
$sanpham_list = $data['sanpham'];

$TongTien = 0;
foreach ($sanpham_list as $sp) {
    $TongTien += $sp['SoLuong'] * $sp['DonGia'];
}

// Kiểm tra số lượng tồn kho trước khi tạo đơn
$check_stock_stmt = $conn->prepare("SELECT TongSL FROM sanpham WHERE ID = ?");
foreach ($sanpham_list as $sp) {
    $check_stock_stmt->bind_param("i", $sp['ID_SanPham']);
    $check_stock_stmt->execute();
    $result = $check_stock_stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if ($row['TongSL'] < $sp['SoLuong']) {
            echo json_encode(["message" => "Sản phẩm '" . $sp['TenSP'] . "' không đủ số lượng! (Còn lại: " . $row['TongSL'] . ")"]);
            exit;
        }
    } else {
        echo json_encode(["message" => "Sản phẩm '" . $sp['TenSP'] . "' không tồn tại!"]);
        exit;
    }
}

$NgayDat = date("Y-m-d H:i:s");

$stmt = $conn->prepare("INSERT INTO donhang (NgayDat, TongTien, ID_KhachHang) VALUES (?, ?, ?)");
$stmt->bind_param("sdi", $NgayDat, $TongTien, $ID_KhachHang);
$stmt->execute();
$ID_DonHang = $stmt->insert_id;

$stmt_ct = $conn->prepare("INSERT INTO chitietdonhang (ID_DonHang, ID_SanPham, TenSP, SoLuong, DonGia) VALUES (?, ?, ?, ?, ?)");
$update_stock_stmt = $conn->prepare("UPDATE sanpham SET TongSL = TongSL - ?, TrangThai = CASE WHEN TongSL <= 0 THEN 2 ELSE TrangThai END WHERE ID = ?");

foreach ($sanpham_list as $sp) {
    $stmt_ct->bind_param("iisid", $ID_DonHang, $sp['ID_SanPham'], $sp['TenSP'], $sp['SoLuong'], $sp['DonGia']);
    $stmt_ct->execute();

    // Trừ số lượng trong kho và cập nhật TrangThai = 2 (Hết hàng) nếu SL bằng 0
    $update_stock_stmt->bind_param("ii", $sp['SoLuong'], $sp['ID_SanPham']);
    $update_stock_stmt->execute();
}

if ($stmt->affected_rows > 0) {
    echo json_encode(["message" => "Tạo đơn hàng thành công"]);
} else {
    echo json_encode(["message" => "Lỗi"]);
}

$conn->close();

?>
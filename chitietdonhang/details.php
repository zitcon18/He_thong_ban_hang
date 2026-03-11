<?php

header("Content-Type: application/json");

include "connect.php";

$data = json_decode(file_get_contents("php://input"), true);

$ID_DonHang = $data['ID_DonHang'];

// Lấy thông tin đơn hàng và khách hàng
$sql_order = "SELECT d.ID, d.NgayDat, d.TongTien, k.TenKH, k.DiaChi, k.SDT
            FROM donhang d
            JOIN khachhang k ON d.ID_KhachHang = k.ID
            WHERE d.ID = ?";
            
$stmt = $conn->prepare($sql_order);
$stmt->bind_param("i", $ID_DonHang);
$stmt->execute();
$result_order = $stmt->get_result();

if($result_order->num_rows == 0){
    echo json_encode(["messagge"=>"Không tìm thấy đơn hàng"]);
    exit;
}

$order = $result_order->fetch_assoc();

// Lấy thông tin sản phẩm
$sql_items = "SELECT sp.TenSP, ctdh.SoLuong, ctdh.DonGia
            FROM chitietdonhang ctdh
            JOIN sanpham sp ON ctdh.ID_SanPham = sp.ID
            WHERE ctdh.ID_DonHang = ?";

$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $ID_DonHang);
$stmt_items->execute();
$result_items = $stmt_items->get_result();

$items = [];
while($row = $result_items->fetch_assoc()){
    $items[] = $row;
}

// Hien thi
$response = ["ID"=>$order['ID'],
            "NgayDat"=>$order['NgayDat'],
            "TongTien"=>$order['TongTien'],
            "KhachHang"=>["TenKH"=>$order['TenKH'],
                        "SDT"=>$order['SDT'],
                        "DiaChi"=>$order['DiaChi']],
            "SanPham"=>$items];

echo json_encode($response, JSON_UNESCAPED_UNICODE);

$conn->close();

?>
<?php

header("Content-Type: application/json");

include "../connect.php";

// Lấy thông tin khách hàng
$sql = "SELECT d.ID, d.NgayDat, d.TongTien, k.TenKH, k.SDT
        FROM donhang d
        JOIN khachhang k ON d.ID_KhachHang = k.ID";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

if (count($data) > 0) {
    echo json_encode($data);
} else {
    echo json_encode(["message" => "Không có đơn hàng"]);
}

$conn->close();

?>
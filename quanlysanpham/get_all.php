<?php

header("Content-Type: application/json");

include "../connect.php";

$sql = "SELECT * FROM sanpham WHERE TrangThai != 0";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>
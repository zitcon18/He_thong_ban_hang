<?php

header("Content-Type: application/json");

include("./../connect.php");

$sql = "SELECT * FROM khachhang";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>
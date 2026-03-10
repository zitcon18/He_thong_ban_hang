<?php

header("Content-Type: application/json");

include("./../connect.php");

$data = json_decode(file_get_contents("php://input"));

$ID = $data->ID;

$sql = "SELECT * FROM khachhang WHERE ID = '$ID'";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();

?>
<?php
header("Content-Type: application/json");
include '../connect.php';

$sql = "SELECT ID, Ten, Email, Level FROM nguoidung";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>
<?php
include 'koneksi.php';
$query = "SELECT * FROM produk_admin";
$result = $conn->query($query);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
?>

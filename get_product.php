<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM produk_admin WHERE id_barang='$id'";
$result = $conn->query($query);
$data = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($data);
?>

<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "DELETE FROM produk_admin WHERE id_barang='$id'";

if ($conn->query($query)) {
    echo "Success";
} else {
    echo "Error: " . $conn->error;
}
?>

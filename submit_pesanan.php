<?php
include 'Database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $status = $_POST['status'];
    $harga = $_POST['harga'];
    $jumlah = $_POST['jumlah'];
    $tanggal_pesan = $_POST['tanggal_pesan'];
    $tanggal_kembali = isset($_POST['tanggal_kembali']) ? $_POST['tanggal_kembali'] : null;

    $query = "INSERT INTO pemesanan (nama_barang, status, harga, jumlah, tanggal_pesan, tanggal_kembali) 
              VALUES ('$nama_barang', '$status', '$harga', '$jumlah', '$tanggal_pesan', " . ($tanggal_kembali ? "'$tanggal_kembali'" : "NULL") . ")";

    if ($conn->query($query) === TRUE) {
        echo json_encode(["success" => true, "message" => "Pemesanan berhasil disimpan!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Terjadi kesalahan: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Metode tidak valid"]);
}
?>

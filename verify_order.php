<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];
    $sql = "UPDATE pemesanan SET status_pesanan = 'sudah bayar' WHERE id_pesanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_pesanan);
    
    if ($stmt->execute()) {
        echo "<script>alert('Pesanan berhasil diverifikasi menjadi sudah bayar!'); window.location.href='adminkonfirm.php';</script>";
    } else {
        echo "<script>alert('Gagal memverifikasi pesanan.'); window.location.href='adminkonfirm.php';</script>";
    }

    $stmt->close();
}

$conn->close();
?>

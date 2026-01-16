<?php
include 'koneksi.php';

if (isset($_POST['id_pesanan'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $sql = "SELECT gambar_pembayaran FROM pemesanan WHERE id_pesanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_pesanan);
    $stmt->execute();
    $stmt->bind_result($gambar_pembayaran);

    if ($stmt->fetch()) {
        echo json_encode(['gambar_pembayaran' => $gambar_pembayaran]);
    } else {
        echo json_encode(['gambar_pembayaran' => null]);
    }

    $stmt->close();
}

$conn->close();
?>

<?php
if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];

    // Koneksi ke database
    include 'koneksi.php';

    // Query untuk menghapus pesanan
    $sql = "DELETE FROM pemesanan WHERE id_pesanan = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_pesanan);
    $stmt->execute();

    // Redirect kembali ke halaman history
    header('Location: historypage.php');
    exit;
}
?>

<?php
include 'koneksi.php';  // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['paymentProof'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $gambar_bukti = $_FILES['paymentProof']['name'];
    $target_dir = "buktipembayaran/";
    $target_file = $target_dir . basename($gambar_bukti);

    // Periksa apakah file yang diunggah adalah gambar
    $check = getimagesize($_FILES['paymentProof']['tmp_name']);
    if ($check !== false) {
        // Cek apakah file sudah ada
        if (move_uploaded_file($_FILES['paymentProof']['tmp_name'], $target_file)) {
            // Update gambar pembayaran di database
            $sql = "UPDATE pemesanan SET gambar_pembayaran='$gambar_bukti' WHERE id_pesanan='$id_pesanan'";

            if ($conn->query($sql) === TRUE) {
                echo "Bukti Pembayaran berhasil diperbarui.";
                header("Location: historypage.php");
                exit();
            } else {
                echo "Terjadi kesalahan saat memperbarui bukti pembayaran.";
            }
        } else {
            echo "Terjadi kesalahan saat mengunggah gambar.";
        }
    } else {
        echo "File yang diunggah bukan gambar.";
    }
}

$conn->close();
?>

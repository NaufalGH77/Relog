<?php
if (isset($_POST['id_pesanan']) && isset($_FILES['paymentProof'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $upload_dir = 'buktipembayaran/';
    $file_tmp = $_FILES['paymentProof']['tmp_name'];
    $file_name = $_FILES['paymentProof']['name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    // Validasi jenis file
    if ($file_ext == 'jpg' || $file_ext == 'jpeg' || $file_ext == 'png') {
        $new_file_name = uniqid() . '.' . $file_ext;
        $target_file = $upload_dir . $new_file_name;

        // Pindahkan file ke folder uploads
        if (move_uploaded_file($file_tmp, $target_file)) {
            // Update status pesanan dan simpan nama file gambar pembayaran
            include 'koneksi.php';
            $sql = "UPDATE pemesanan SET gambar_pembayaran = ?, status_pesanan = 'proses' WHERE id_pesanan = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $new_file_name, $id_pesanan);
            $stmt->execute();
            
            header('Location: historypage.php');
        } else {
            echo "Terjadi kesalahan saat mengupload file.";
        }
    } else {
        echo "Format file tidak valid. Silakan unggah gambar dalam format JPG, JPEG, atau PNG.";
    }
}
?>

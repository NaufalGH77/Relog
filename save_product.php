<?php
require_once 'Database/config.php';  // Pastikan file koneksi PDO sudah benar

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data produk dari form
    $id_barang = $_POST['id_barang'] ?? null;
    $nama_barang = $_POST['nama_barang'];
    $deskripsi_barang = $_POST['deskripsi_barang'];
    $harga_barang_beli = $_POST['harga_barang_beli'];
    $harga_barang_rental = $_POST['harga_barang_rental'];
    $kondisi = $_POST['kondisi'];
    $jumlah_barang = $_POST['jumlah_barang'];
    $gambar_barang = "";

    try {
        // Validasi input (misalnya pengecekan harga atau jumlah barang)
        if (!is_numeric($harga_barang_beli) || !is_numeric($jumlah_barang) || !is_numeric($harga_barang_rental)) {
            echo "Harga atau jumlah barang tidak valid!";
            exit;
        }

        // Proses upload gambar jika ada
        if (!empty($_FILES['gambar_barang']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['gambar_barang']['type'], $allowedTypes)) {
                $uploadDir = 'gambar/produk/';
                // Create directory if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                // Store only filename (without path) in database
                $gambar_barang = basename($_FILES['gambar_barang']['name']);
                $uploadPath = $uploadDir . $gambar_barang;
                
                if (!move_uploaded_file($_FILES['gambar_barang']['tmp_name'], $uploadPath)) {
                    echo "Gagal mengupload gambar.";
                    exit;
                }
            } else {
                echo "Format gambar tidak valid. Gunakan JPEG, PNG, atau GIF.";
                exit;
            }
        }

        // Siapkan query untuk insert atau update data
        if (empty($id_barang)) {
            // Insert produk baru
            $query = "
                INSERT INTO produk_admin (nama_barang, deskripsi_barang, harga_barang_beli, harga_barang_rental, kondisi, jumlah_barang, gambar_barang)
                VALUES (:nama_barang, :deskripsi_barang, :harga_barang_beli, :harga_barang_rental, :kondisi, :jumlah_barang, :gambar_barang)
            ";

            // Persiapkan statement
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':nama_barang', $nama_barang);
            $stmt->bindParam(':deskripsi_barang', $deskripsi_barang);
            $stmt->bindParam(':harga_barang_beli', $harga_barang_beli);
            $stmt->bindParam(':harga_barang_rental', $harga_barang_rental);
            $stmt->bindParam(':kondisi', $kondisi);
            $stmt->bindParam(':jumlah_barang', $jumlah_barang);
            $stmt->bindParam(':gambar_barang', $gambar_barang);

            // Eksekusi query
            if ($stmt->execute()) {
                echo "Produk berhasil disimpan!";
            } else {
                echo "Gagal menyimpan produk.";
            }
        } else {
            // Update produk jika id_barang tersedia
            // Jika tidak ada gambar baru, gunakan gambar lama
            if (empty($gambar_barang)) {
                // Ambil gambar lama dari database
                $stmtOld = $pdo->prepare("SELECT gambar_barang FROM produk_admin WHERE id_barang = :id_barang");
                $stmtOld->bindParam(':id_barang', $id_barang);
                $stmtOld->execute();
                $oldProduct = $stmtOld->fetch(PDO::FETCH_ASSOC);
                $gambar_barang = $oldProduct['gambar_barang'] ?? '';
            }
            
            $query = "
                UPDATE produk_admin
                SET nama_barang = :nama_barang, deskripsi_barang = :deskripsi_barang, harga_barang_beli = :harga_barang_beli, 
                harga_barang_rental = :harga_barang_rental, kondisi = :kondisi, jumlah_barang = :jumlah_barang, gambar_barang = :gambar_barang
                WHERE id_barang = :id_barang
            ";

            // Persiapkan statement
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':id_barang', $id_barang);
            $stmt->bindParam(':nama_barang', $nama_barang);
            $stmt->bindParam(':deskripsi_barang', $deskripsi_barang);
            $stmt->bindParam(':harga_barang_beli', $harga_barang_beli);
            $stmt->bindParam(':harga_barang_rental', $harga_barang_rental);
            $stmt->bindParam(':kondisi', $kondisi);
            $stmt->bindParam(':jumlah_barang', $jumlah_barang);
            $stmt->bindParam(':gambar_barang', $gambar_barang);

            // Eksekusi query
            if ($stmt->execute()) {
                echo "Produk berhasil diperbarui!";
            } else {
                echo "Gagal memperbarui produk.";
            }
        }
    } catch (PDOException $e) {
        // Tangani kesalahan koneksi dan eksekusi
        echo "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>

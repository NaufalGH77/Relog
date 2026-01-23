<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "relog database";

$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari tabel produk_admin untuk dropdown nama_barang
$sql = "SELECT nama_barang, harga_barang_beli, harga_barang_rental, jumlah_barang FROM produk_admin";
$result = $conn->query($sql);

$barang = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $barang[] = $row;
    }
}

// Menyimpan data form ke tabel pemesanan jika form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data form
    $nama_barang = $_POST['nama_barang'];
    $status = $_POST['status'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    $tanggal_pemesanan = $_POST['tanggal_pemesanan'];

    // Jika status "Beli", kosongkan tanggal_pengembalian
    $tanggal_pengembalian = $status === 'Rental' ? ($_POST['tanggal_pengembalian'] ?? null) : null;

    // Hapus simbol 'Rp' dan koma dari harga untuk memastikan format numerik
    $harga = str_replace(['Rp', '.', ' '], '', $harga);  // Remove 'Rp', commas, and spaces
    $harga = (int) $harga;  // Convert to integer

    // Insert data ke tabel pemesanan dengan status_pesanan = 'belum dibayar'
    $sql = "INSERT INTO pemesanan (nama_barang, status, harga, jumlah, tanggal_pemesanan, tanggal_pengembalian, status_pesanan) 
            VALUES (?, ?, ?, ?, ?, ?, 'belum dibayar')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiss", $nama_barang, $status, $harga, $jumlah, $tanggal_pemesanan, $tanggal_pengembalian);
    $stmt->execute();

    // Update jumlah_barang di produk_admin
    $sql_update = "UPDATE produk_admin SET jumlah_barang = jumlah_barang - ? WHERE nama_barang = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("is", $jumlah, $nama_barang);
    $stmt_update->execute();

    // Redirect atau pesan sukses
    echo "<script>alert('Pemesanan berhasil! Status pesanan: Belum Dibayar'); window.location='pembayaranpage.php';</script>";
}



?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headerfooter3.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="gambar/Logo4.png" width="190" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="browsingbarangpage.php">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="aboutuspage.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="loginpage.php">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link" href="historypage.php">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilepage.php">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h3 class="text-center mb-4">Form Pemesanan</h3>

        <form action="pemesananpage.php" method="POST" id="formPemesanan">
            <div class="mb-3">
                <label for="namaBarang" class="form-label">Nama Barang</label>
                <select class="form-select" id="namaBarang" name="nama_barang" required>
                    <option value="">Pilih Barang</option>
                    <!-- Loop PHP -->
                    <?php foreach ($barang as $item): ?>
                        <option value="<?= $item['nama_barang'] ?>" data-harga-beli="<?= $item['harga_barang_beli'] ?>" data-harga-rental="<?= $item['harga_barang_rental'] ?>" data-jumlah="<?= $item['jumlah_barang'] ?>">
                            <?= $item['nama_barang'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="Beli">Beli</option>
                    <option value="Rental">Rental</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" step="1" value="1" required>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="text" class="form-control" id="harga" name="harga" readonly>
            </div>

            <div class="mb-3">
                <label for="tanggalPemesanan" class="form-label">Tanggal Pemesanan</label>
                <input type="date" class="form-control" id="tanggalPemesanan" name="tanggal_pemesanan" required
                    min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+1 year')) ?>">
            </div>

            <div class="mb-3" id="tanggalPengembalianGroup" style="display: none;">
                <label for="tanggalPengembalian" class="form-label">Tanggal Pengembalian</label>
                <input type="date" class="form-control" id="tanggalPengembalian" name="tanggal_pengembalian">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">Pesan</button>
            </div>
        </form>
    </div>

    <footer class="bg-#240750 text-light text-center py-3">
        <p>2024 ReLog. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const namaBarang = document.getElementById('namaBarang');
        const jumlah = document.getElementById('jumlah');
        const harga = document.getElementById('harga');
        const status = document.getElementById('status');
        const tanggalPengembalianGroup = document.getElementById('tanggalPengembalianGroup');

        namaBarang.addEventListener('change', () => {
            const selectedOption = namaBarang.options[namaBarang.selectedIndex];
            const hargaBeli = parseInt(selectedOption.getAttribute('data-harga-beli')) || 0;
            const hargaRental = parseInt(selectedOption.getAttribute('data-harga-rental')) || 0;
            const statusValue = status.value;
            const hargaBarang = statusValue === 'Rental' ? hargaRental : hargaBeli;
            const jumlahBarang = parseInt(jumlah.value) || 1;
            harga.value = "Rp " + (hargaBarang * jumlahBarang).toLocaleString('id-ID');
        });

        jumlah.addEventListener('input', () => {
            const selectedOption = namaBarang.options[namaBarang.selectedIndex];
            const hargaBeli = parseInt(selectedOption.getAttribute('data-harga-beli')) || 0;
            const hargaRental = parseInt(selectedOption.getAttribute('data-harga-rental')) || 0;
            const statusValue = status.value;
            const hargaBarang = statusValue === 'Rental' ? hargaRental : hargaBeli;
            const jumlahBarang = parseInt(jumlah.value) || 1;
            harga.value = "Rp " + (hargaBarang * jumlahBarang).toLocaleString('id-ID');
        });

        status.addEventListener('change', () => {
            if (status.value === 'Rental') {
                tanggalPengembalianGroup.style.display = 'block';
            } else {
                tanggalPengembalianGroup.style.display = 'none';
            }
        });

        document.getElementById('formPemesanan').addEventListener('submit', (event) => {
            if (!namaBarang.value || !status.value || !jumlah.value || !harga.value) {
                event.preventDefault();
                alert('Semua field harus diisi dengan benar.');
            }
        });
    </script>
</body>
</html>

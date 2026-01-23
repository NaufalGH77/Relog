<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Konfirmasi Pemesanan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
        <div class="container">
            <a class="navbar-brand" href="adminproduk.php">
                <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="adminproduk.php">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="adminkonfirm.php">Konfirmasi Pemesanan</a>
                    </li>
                    <!-- Gantikan Sign In dengan Log Out -->
                    <li class="nav-item">
                        <!-- Tombol Logout yang menjalankan fungsi logout PHP -->
                        <a class="nav-link" href="logout.php">Log Out</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <table class="table table-hover table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Pesan</th>
                    <th>Status Pesanan</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pemesanan</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Status Pembayaran</th>
                    <th>Bukti Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'koneksi.php';  // Include koneksi database

                $sql = "SELECT * FROM pemesanan";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Cek apakah tanggal_pengembalian kosong
                        $tanggal_pengembalian = empty($row['tanggal_pengembalian']) ? 'Tidak ada' : date('d-m-Y', strtotime($row['tanggal_pengembalian']));

                        echo "<tr>
                                <td>{$row['id_pesanan']}</td>
                                <td>{$row['nama_barang']}</td>
                                <td>" . date('d-m-Y', strtotime($row['tanggal_pemesanan'])) . "</td>
                                <td>{$row['status']}</td>
                                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td>{$row['jumlah']}</td>
                                <td>" . date('d-m-Y', strtotime($row['tanggal_pemesanan'])) . "</td>
                                <td>{$tanggal_pengembalian}</td>
                                <td>{$row['status_pesanan']}</td>";

                        // Menampilkan gambar bukti pembayaran jika ada
                        $gambar_pembayaran = $row['gambar_pembayaran'] ? "<img src='buktipembayaran/{$row['gambar_pembayaran']}' alt='Bukti Pembayaran' width='100' style='cursor: pointer;' onclick='showImagePopup(\"buktipembayaran/{$row['gambar_pembayaran']}\")'>" : "Tidak ada";

                        echo "<td>{$gambar_pembayaran}</td>";

                        echo "<td>";

                        // Hanya tampilkan tombol verifikasi jika status pesanan "proses"
                        if ($row['status_pesanan'] == 'proses') {
                            echo "<button class='btn btn-warning' onclick='verifyOrder({$row['id_pesanan']})'>Verifikasi</button>";
                        }

                        echo "</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='11'>Tidak ada data pemesanan.</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal untuk menampilkan gambar bukti pembayaran -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Gambar Bukti Pembayaran</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="Bukti Pembayaran" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-#240750 text-light text-center py-3">
        <p>2024 ReLog. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function verifyOrder(orderId) {
            if (confirm("Apakah Anda yakin ingin memverifikasi pesanan ini?")) {
                window.location.href = "verify_order.php?id=" + orderId;
            }
        }

        // Menampilkan gambar bukti pembayaran di modal
        function showImagePopup(imageUrl) {
            document.getElementById('modalImage').src = imageUrl;
            $('#imageModal').modal('show');
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
        <div class="container">
            <a class="navbar-brand" href="homepage.php">
                <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="homepage.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="browsingbarangpage.php">Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="aboutuspage.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="loginpage.php">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="historypage.php">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profilepage.php">Profile</a>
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
                                <td>{$row['status_pesanan']}</td>
                                <td>";

                        if ($row['status_pesanan'] == 'belum dibayar') {
                            echo "<button class='btn btn-danger' onclick='cancelOrder({$row['id_pesanan']})'>Cancel</button>
                                  <button class='btn btn-success' onclick='showPaymentPopup({$row['id_pesanan']}, \"pay\")'>Bayar</button>";
                        } elseif ($row['status_pesanan'] == 'proses') {
                            echo "<button class='btn btn-warning' onclick='showPaymentPopup({$row['id_pesanan']}, \"edit\")'>Edit</button>";
                        } elseif ($row['status_pesanan'] == 'sudah bayar') {
                            echo "<button class='btn btn-info' onclick='printPaymentProof({$row['id_pesanan']})'>Print</button>";
                        }

                        echo "</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='10'>Tidak ada data pemesanan.</td></tr>";
                }

                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Modal untuk upload atau edit bukti pembayaran -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Upload atau Edit Bukti Pembayaran</h5>
                </div>
                <form id="paymentForm" method="POST" action="upload_bukti_pembayaran.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" id="orderId" name="id_pesanan" value="">
                        <input type="hidden" id="actionType" name="actionType" value="">
                        <label for="paymentProof">Pilih Gambar Bukti Pembayaran:</label>
                        <input type="file" class="form-control" id="paymentProof" name="paymentProof" required>
                        <!-- Jika editing, tampilkan gambar sebelumnya -->
                        <div id="currentImageContainer" style="display: none;">
                            <label>Gambar Bukti Pembayaran Sebelumnya:</label>
                            <img id="currentImage" src="" alt="Bukti Pembayaran" width="150" class="img-fluid">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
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
        function cancelOrder(orderId) {
            if (confirm("Apakah Anda yakin ingin membatalkan pesanan ini?")) {
                window.location.href = "cancel_order.php?id=" + orderId;
            }
        }

        function showPaymentPopup(orderId, actionType) {
            document.getElementById('orderId').value = orderId;
            document.getElementById('actionType').value = actionType;

            if (actionType === "edit") {
                document.getElementById("paymentModalLabel").innerText = "Edit Bukti Pembayaran";
                document.getElementById("currentImageContainer").style.display = 'block';
                fetchCurrentImage(orderId);
            } else if (actionType === "pay") {
                document.getElementById("paymentModalLabel").innerText = "Upload Bukti Pembayaran";
                document.getElementById("currentImageContainer").style.display = 'none';
            }

            $('#paymentModal').modal('show');
        }

        function fetchCurrentImage(orderId) {
            // Mengambil gambar bukti pembayaran yang ada melalui AJAX
            $.ajax({
                url: "get_current_image.php",
                method: "POST",
                data: { id_pesanan: orderId },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.gambar_pembayaran) {
                        // Menampilkan gambar yang ada jika sudah ada
                        document.getElementById("currentImage").src = "buktipembayaran/" + data.gambar_pembayaran;
                    } else {
                        // Jika belum ada gambar
                        document.getElementById("currentImage").src = "";
                    }
                }
            });
        }

        function printPaymentProof(orderId) {
            // Mengambil gambar bukti pembayaran dan membuka dialog print
            $.ajax({
                url: "get_current_image.php",
                method: "POST",
                data: { id_pesanan: orderId },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.gambar_pembayaran) {
                        var printWindow = window.open('', '', 'width=800,height=600');
                        printWindow.document.write('<html><head><title>Print Bukti Pembayaran</title></head><body>');
                        printWindow.document.write('<img src="buktipembayaran/' + data.gambar_pembayaran + '" alt="Bukti Pembayaran" style="width: 100%;"/>');
                        printWindow.document.write('</body></html>');
                        printWindow.document.close();
                        printWindow.print();
                    }
                }
            });
        }
    </script>
</body>
</html>

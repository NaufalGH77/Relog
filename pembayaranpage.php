<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .card {
            cursor: pointer;
        }

        .modal-body ul {
            padding-left: 1.5rem;
        }

        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .content-wrapper {
            flex: 1;
        }

        footer {
            background-color: #240750;
            color: white;
            margin-top : 30px;
        }
    </style>

    <title>Pembayaran</title>
</head>

<body>
    <header class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
        <div class="container-fluid">
            <a class="navbar-brand" href="homepage.php">
                <img src="gambar/Logo4.png" alt="Logo" width="150">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="browsingbarangpage.php">Product</a></li>
                    <li class="nav-item"><a class="nav-link" href="aboutuspage.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="loginpage.php">Sign In</a></li>
                    <li class="nav-item"><a class="nav-link" href="historypage.php">History</a></li>
                    <li class="nav-item"><a class="nav-link" href="profilepage.php">Profile</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Pembayaran</h2>
        <div class="row justify-content-center g-4">
            <!-- Bank Mandiri Card -->
            <div class="col-md-6">
                <div class="card text-center shadow-sm" data-bs-toggle="modal" data-bs-target="#mandiriModal">
                    <div class="card-body">
                        <h5 class="card-title">Bank Mandiri</h5>
                        <p class="card-text">Nomor Rekening: 738479378393</p>
                    </div>
                </div>
            </div>
            <!-- BCA Card -->
            <div class="col-md-6">
                <div class="card text-center shadow-sm" data-bs-toggle="modal" data-bs-target="#bcaModal">
                    <div class="card-body">
                        <h5 class="card-title">Bank BCA</h5>
                        <p class="card-text">Nomor Rekening: 847509378399</p>
                    </div>
                </div>
            </div>
            <!-- BNI Card -->
            <div class="col-md-6">
                <div class="card text-center shadow-sm" data-bs-toggle="modal" data-bs-target="#bniModal">
                    <div class="card-body">
                        <h5 class="card-title">Bank BNI</h5>
                        <p class="card-text">Nomor Rekening: 637464893762</p>
                    </div>
                </div>
            </div>
            <!-- QRIS Card -->
            <div class="col-md-6">
                <div class="card text-center shadow-sm" data-bs-toggle="modal" data-bs-target="#qrisModal">
                    <div class="card-body">
                        <h5 class="card-title">QRIS</h5>
                        <p class="card-text">Scan QR untuk pembayaran</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-light text-center py-3" style="background-color: #240750;">
        <p>&copy; 2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Modal for Bank Mandiri -->
    <div class="modal fade" id="mandiriModal" tabindex="-1" aria-labelledby="mandiriModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mandiriModalLabel">Petunjuk Pembayaran - Bank Mandiri</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul>
                        <li>Transfer ke rekening: 738479378393 atas nama PT ReLog.</li>
                        <li>Masukkan nominal sesuai tagihan.</li>
                        <li>Kirim bukti transfer melalui email kami di admin@relog.com.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for BCA -->
    <div class="modal fade" id="bcaModal" tabindex="-1" aria-labelledby="bcaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bcaModalLabel">Petunjuk Pembayaran - Bank BCA</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul>
                        <li>Transfer ke rekening: 847509378399 atas nama PT ReLog.</li>
                        <li>Masukkan nominal sesuai tagihan.</li>
                        <li>Kirim bukti transfer melalui email kami di admin@relog.com.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for BNI -->
    <div class="modal fade" id="bniModal" tabindex="-1" aria-labelledby="bniModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bniModalLabel">Petunjuk Pembayaran - Bank BNI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul>
                        <li>Transfer ke rekening: 637464893762 atas nama PT ReLog.</li>
                        <li>Masukkan nominal sesuai tagihan.</li>
                        <li>Kirim bukti transfer melalui email kami di admin@relog.com.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for QRIS -->
    <div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrisModalLabel">Petunjuk Pembayaran - QRIS</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Silakan scan QR di bawah ini untuk melakukan pembayaran:</p>
                    <img src="gambar/Qris.jpeg.jpg" alt="QR Code" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

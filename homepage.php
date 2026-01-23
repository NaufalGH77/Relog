<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReLog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden; 
        }

        /* Styling navbar */
        nav ul {
            font-weight: bold;
        }

        .navbar {
            margin: 0;
        }

        header {
            margin: 0;
            padding: 0;
        }

        footer {
            background-color: #240750;
        }
    </style>
</head>
<body class="bg-light">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
            <div class="container">
                <a class="navbar-brand" href="homepage.php">
                    <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="homepage.php">Home</a>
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
                            <a class="nav-link" href="historypage.php">History</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profilepage.php">Profile</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="text-center">
            <h1>ReLog</h1>
            <p class="lead" id="desc">ReLog – Solusi Logistik Terpercaya untuk Setiap Pengiriman Anda.</p>
            <h2 id="lyna">Layanan</h2>
        </div>

        <!-- Services Section -->
        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <img src="gambar/forklift.png" class="card-img-top" alt="Forklift">
                    <div class="card-body">
                        <h4 class="card-title">Peralatan Gudang</h4>
                        <p class="card-text">Sewa berbagai macam peralatan gudang seperti forklift, pallet jack, dan lainnya.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <img src="gambar/pickuptruck.png" class="card-img-top" alt="Pickup Truck">
                    <div class="card-body">
                        <h4 class="card-title">Transportasi Logistik</h4>
                        <p class="card-text">Kami menyediakan kendaraan angkut logistik yang siap membantu distribusi Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-light text-center py-3">
        <p>&copy; 2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

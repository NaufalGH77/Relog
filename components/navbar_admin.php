<?php
/**
 * Navbar Admin Component
 * Digunakan untuk halaman-halaman admin
 * Usage: <?php include 'components/navbar_admin.php'; ?>
 */

// Tentukan halaman yang aktif berdasarkan nama file saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
    <div class="container">
        <a class="navbar-brand" href="adminproduk.php">
            <img src="gambar/Logo4.png" width="150" alt="ReLog Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'adminproduk.php') ? 'active' : ''; ?>" href="adminproduk.php">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'adminkonfirm.php') ? 'active' : ''; ?>" href="adminkonfirm.php">Konfirmasi Pemesanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="adminlogin.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
/**
 * Navbar User Component
 * Digunakan untuk halaman-halaman customer (user)
 * Usage: <?php include 'components/navbar_user.php'; ?>
 */

// Tentukan halaman yang aktif berdasarkan nama file saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>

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
                    <a class="nav-link <?php echo ($current_page == 'homepage.php') ? 'active' : ''; ?>" aria-current="page" href="homepage.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'browsingbarangpage.php') ? 'active' : ''; ?>" href="browsingbarangpage.php">Product</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'aboutuspage.php') ? 'active' : ''; ?>" href="aboutuspage.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'loginpage.php') ? 'active' : ''; ?>" href="loginpage.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'historypage.php') ? 'active' : ''; ?>" href="historypage.php">History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'profilepage.php') ? 'active' : ''; ?>" href="profilepage.php">Profile</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
/**
 * CONTOH TEMPLATE HALAMAN USER/CUSTOMER
 * 
 * Gunakan template ini sebagai referensi untuk membuat halaman baru atau
 * mengupdate halaman yang sudah ada
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nama Halaman - ReLog</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Navbar CSS (PENTING!) -->
    <link rel="stylesheet" href="components/navbar.css">
    
    <!-- CSS Halaman Lainnya -->
    <link rel="stylesheet" href="headernfooter3.css">
    
    <style>
        body, html {
            margin: 0;
            padding: 0;
            overflow-x: hidden; 
        }

        footer {
            background-color: #240750;
            color: white;
            text-align: center;
            padding: 20px 0;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Include Navbar User Component -->
    <?php include 'components/navbar_user.php'; ?>

    <!-- Main Content -->
    <div class="container my-5">
        <h1>Konten Halaman Anda Di Sini</h1>
        <!-- ... rest of your content ... -->
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

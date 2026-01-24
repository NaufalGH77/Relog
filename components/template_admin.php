<?php
/**
 * CONTOH TEMPLATE HALAMAN ADMIN
 * 
 * Gunakan template ini sebagai referensi untuk membuat halaman admin baru atau
 * mengupdate halaman admin yang sudah ada
 */
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin - ReLog</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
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

        .container {
            margin-top: 30px;
        }

        footer {
            background-color: #240750;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Include Navbar Admin Component -->
    <?php include 'components/navbar_admin.php'; ?>

    <!-- Main Content -->
    <div class="container">
        <h1>Konten Halaman Admin Anda Di Sini</h1>
        <!-- ... rest of your content ... -->
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="components/navbar.css">
    <link rel="stylesheet" href="headernfooter1.css">
    <!-- Custom CSS (jika diperlukan) -->
    <style>
        body { 
            background-color: #f8f8ee;
            color: #240750;
            font-family: "Futura", sans-serif;
        }
        nav {
            background-color: #240750;
            overflow: hidden;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 5px;
            text-align: center;
            font-family: "Futura", sans-serif;
            font-weight: bold;
        }
        #headerR {
            color: #f8f8ee;
            font-size: 25.3px;
            font-family: "Futura", sans-serif;
        }
        nav ul li {
            display: inline;
            margin-right: 20px;
        }
        nav ul li a {
            text-decoration: none;
            color: #f8f8ee;
            font-size: 15.8px;
            padding-left: 15px;
            padding-right: 15px;
        }
        #ul1 {
            text-align: right;
            font-family: "Futura", sans-serif;
            font-weight: bold;
            font-size: 17.1px;
            color: #240750;
            padding-left: 15px;
            padding-right: 15px;
        }
        #ul2 {
            text-align: right;
            font-family: "Futura", sans-serif;
            font-size: 10.8px;
            color: #240750;
            padding-left: 15px;
            padding-right: 15px;
        }
        #footer1 {
            font-size: 13px;
            color: #240750;
            text-align: left;
            color: white;
            padding: 10px 0;
            margin-top: 30px;
            font-family: "Futura", sans-serif;
            padding-left: 15px;
            padding-right: 15px;
        }
        .footer {
            background-color: #3c185b;
            color: #f8f8ee;
            padding: 20px 0;
        }

    </style>
</head>

<body>
    <!-- Navbar -->
    <?php include 'components/navbar_user.php'; ?>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-12">
                <h2 id="about" class="text-center">About Us</h2>
                <p id="slmt" class="text-center">Selamat Datang di Relog</p>
                <p class="text-center">
                    ReLog adalah Website logistik yang berkomitmen memberikan solusi pengiriman cepat, aman, dan andal. 
                    Dengan dukungan teknologi modern dan tim profesional berpengalaman, kami melayani pengiriman domestik dan 
                    internasional, manajemen pergudangan, serta solusi rantai pasokan yang disesuaikan dengan kebutuhan Anda.
                    <br>Fokus kami adalah memastikan barang Anda sampai dengan tepat waktu dan dalam kondisi sempurna. Kami 
                    selalu siap menjadi mitra terpercaya dalam setiap langkah bisnis Anda.
                </p>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="row mt-4 text-end">
            <div class="col-lg-12">
                <h3 id="ul1">Hubungi Kami</h3>
                <p id="ul2">Email: info@yourcompany.com</p>
                <p id="ul2">Phone: 123-456-7890</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-#240750 text-light text-center py-3">
        <p>2024 ReLog. All rights reserved.</p>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
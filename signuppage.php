<?php
// Contoh script untuk registrasi admin baru
require_once 'Database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $ulangi_password = $_POST['ulangi_password'];
    
    try {
        // Validasi input
        if ($password !== $ulangi_password) {
            echo "Password dan ulangi password tidak cocok!";
            exit;
        }

        // Hash password sebelum menyimpan ke database
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Siapkan statement SQL
        $stmt = $pdo->prepare("
            INSERT INTO profile (nama_lengkap, phone_number, email, password, ulangi_password) 
            VALUES (:nama_lengkap, :phone_number, :email, :password, :ulangi_password)
        ");
        $stmt->bindParam(':nama_lengkap', $nama_lengkap);
        $stmt->bindParam(':phone_number', $phone_number);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':ulangi_password', $ulangi_password);

        // Eksekusi statement
        if ($stmt->execute()) {
            echo "akun berhasil didaftarkan!";
        } else {
            echo "Gagal mendaftarkan akun";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">   
    <link rel="stylesheet" href="headernfooter2.css">   
    <title>Sign Up</title>
</head>
<body>
    <header>
        <a class="nav-link" href="homepage.php"><img src="gambar/Logo4.png" width="190" class="img-fluid"></a>
    </header>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center">Sign Up</h2>

                        <form method="POST" action="">
                            <div class="mb-3">   
                                <label for="name" class="form-label">Nama Lengkap:</label>
                                <input type="text" class="form-control" id="name" name="nama_lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label for="nohp" class="form-label">Nomor Handphone:</label>
                                <input type="text" class="form-control" id="nohp" name="phone_number" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>   
                            <div class="mb-3">
                                <label for="ulangi_password" class="form-label">Ulangi Password:</label>
                                <input type="password" class="form-control" id="ulangi_password" name="ulangi_password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Sign Up</button>
                        </form>
                        <p class="text-center mt-2">Sudah punya akun? <a href="loginpage.php">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-#240750 text-light text-center py-3">
        <p>2024 ReLog. All rights reserved.</p>
    </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



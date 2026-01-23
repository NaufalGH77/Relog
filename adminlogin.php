<?php
// Memulai session
session_start();

// Koneksi ke database
require_once 'Database/config.php';

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_admin = htmlspecialchars($_POST['email']);
    $password_admin = htmlspecialchars($_POST['password']);

    try {
        // Query untuk mencari user berdasarkan email
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email_admin = :email_admin");
        $stmt->bindParam(':email_admin', $email_admin);
        $stmt->execute();

        // Ambil data user
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Verifikasi password
            if (password_verify($password_admin, $user['password_admin'])) {
                // Simpan data admin di session
                $_SESSION['admin_id'] = $user['id_admin'];
                $_SESSION['admin_email'] = $user['email_admin'];

                // Redirect ke halaman admin
                header("Location: adminproduk.php");
                exit();
            } else {
                $error_message = "Password salah.";
            }
        } else {
            $error_message = "Email tidak ditemukan.";
        }
    } catch (PDOException $e) {
        $error_message = "Error: " . $e->getMessage();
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
    <title>Login Page</title>
</head>
<body>
    <header>
        <a class="nav-link" href="homepage.php">
            <img src="gambar/Logo4.png" width="190" class="img-fluid">
        </a>
    </header>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center">Admin Login</h2>   
                        <!-- Menampilkan pesan sukses atau error -->
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger text-center"><?= $error_message; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Login</button>
                        </form>
                        <p class="text-center mt-2">Login sebagai <a href="loginpage.php">customer</a></p>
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

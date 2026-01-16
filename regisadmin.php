<?php
// Koneksi ke database
require_once 'Database/config.php';

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_admin = htmlspecialchars($_POST['email_admin']);
    $password_admin = htmlspecialchars($_POST['password_admin']);

    // Validasi input
    if (empty($email_admin) || empty($password_admin)) {
        $error_message = "Semua kolom wajib diisi.";
    } else {
        try {
            // Hash password
            $hashed_password = password_hash($password_admin, PASSWORD_DEFAULT);

            // Query untuk memasukkan data admin ke database
            $stmt = $pdo->prepare("INSERT INTO admin (email_admin, password_admin) VALUES (:email_admin, :password_admin)");
            $stmt->bindParam(':email_admin', $email_admin);
            $stmt->bindParam(':password_admin', $hashed_password);

            if ($stmt->execute()) {
                $success_message = "Registrasi berhasil! Anda dapat login sekarang.";
            } else {
                $error_message = "Registrasi gagal. Silakan coba lagi.";
            }
        } catch (PDOException $e) {
            // Tangani error, misalnya jika email_admin sudah terdaftar
            if ($e->getCode() == 23000) {
                $error_message = "Email sudah terdaftar. Silakan gunakan email lain.";
            } else {
                $error_message = "Error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"> 
    <title>Register Admin</title>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center">Register Admin</h2>
                        <!-- Menampilkan pesan sukses atau error -->
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger text-center"><?= $error_message; ?></div>
                        <?php endif; ?>
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success text-center"><?= $success_message; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email_admin" class="form-label">Email Admin:</label>
                                <input type="email" class="form-control" id="email_admin" name="email_admin" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_admin" class="form-label">Password:</label>
                                <input type="password" class="form-control" id="password_admin" name="password_admin" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Register</button>
                        </form>
                        <p class="text-center mt-2">Kembali ke <a href="loginpage.php">Halaman Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

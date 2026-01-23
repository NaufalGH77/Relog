<?php
// Mulai sesi
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: loginpage.php");
    exit();
}

// Tambahkan logika log out
if (isset($_POST['logout'])) {
    session_unset(); // Menghapus semua data sesi
    session_destroy(); // Menghancurkan sesi
    header("Location: loginpage.php"); // Redirect ke halaman login
    exit();
}

// Ambil data dari sesi pengguna
$user_id = $_SESSION['user_id'];

// Koneksi ke database
require_once 'Database/config.php';

$message = "";
$currentPassword = "";

try {
    // Mendapatkan data current password dari database
    $stmt = $pdo->prepare("SELECT ulangi_password FROM profile WHERE id_customer = :id_customer");
    $stmt->execute(['id_customer' => $user_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $currentPassword = $result['ulangi_password'];
    } else {
        $message = "<div class='alert alert-danger text-center'>User not found!</div>";
    }

    // Proses pembaruan password jika form dikirim
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['logout'])) {
        $new_password = htmlspecialchars($_POST['new_password']);
        $confirm_password = htmlspecialchars($_POST['confirm_password']);

        if ($new_password === $confirm_password) {
            // Update password di database
            $updateStmt = $pdo->prepare("UPDATE profile SET ulangi_password = :new_password WHERE id_customer = :id_customer");
            $updateStmt->execute([
                'new_password' => $new_password, // Pertimbangkan untuk mengenkripsi password menggunakan password_hash()
                'id_customer' => $user_id,
            ]);

            $message = "<div class='alert alert-success text-center'>Password updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Passwords do not match!</div>";
        }
    }
} catch (PDOException $e) {
    $message = "<div class='alert alert-danger text-center'>Error: " . $e->getMessage() . "</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Settings</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Futura", sans-serif;
            background-color: #f8f8ee;
        }
        header, footer {
            background-color: #240750;
            color: white;
            text-align: center;
            padding: 15px;
        }
        header img {
            width: 150px;
        }
        .container {
            width: 70%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        footer {
            position: static;
            width: 100%;
            bottom: 0;
            padding: 10px;
        }
        .sidebar {
            width: 25%;
            float: left;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-right: 20px;
        }
        .content {
            width: 70%;
            float: left;
        }
        ul.navbar {
            list-style: none;
            padding: 0;
            margin: 10px 0;
            font-family: "Futura", sans-serif;
            font-weight: bold;
        }
        ul.navbar li {
            display: inline;
            margin-right: 20px;
        }
        ul.navbar li a {
            color: white;
            text-decoration: none;
        }
        ul.navbar li a:hover {
            text-decoration: underline;
        }
        ul.list-unstyled a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #240750;
        }
        ul.list-unstyled a:hover {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>

<header>
    <a href="homepage.php"><img src="gambar/Logo4.png" alt="Logo ReLog"></a>
    <h1>Password Settings</h1>
    <ul class="navbar">
        <li><a href="homepage.php">Home</a></li>
        <li><a href="browsingbarangpage.php">Product</a></li>
        <li><a href="aboutuspage.php">About Us</a></li>
        <li><a href="loginpage.php">Sign In</a></li>
        <li><a href="historypage.php">History</a></li>
        <li><a href="profilepage.php">Profile</a></li>
    </ul>
</header>

<div class="container">
    <div class="sidebar">
        <ul class="list-unstyled">
            <li><a href="profilepage.php">Account</a></li>
            <li><a href="passwordpage.php" class="active">Password</a></li>
        </ul>
    </div>

    <div class="content">
        <?= $message ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Current Password</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($currentPassword); ?>" readonly>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" class="form-control" name="new_password" required>
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" class="form-control" name="confirm_password" required>
            </div>
            <div class="text-right">
                <button type="submit" class="btn btn-primary">Update Password</button>
                <button type="reset" class="btn btn-secondary">Cancel</button>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="logout" class="btn btn-danger">Log Out</button>
                </form>
            </div>
        </form>
    </div>
</div>

<footer>
    <p>2024 ReLog. All rights reserved.</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

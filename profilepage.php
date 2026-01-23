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
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Koneksi ke database
require_once 'Database/config.php';

// Ambil data profil pengguna dari database
try {
    $stmt = $pdo->prepare("SELECT * FROM profile WHERE id_customer = :id_customer");
    $stmt->bindParam(':id_customer', $user_id);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Jika data ditemukan, isi variabel dengan data dari database, jika tidak set ke string kosong
    $first_name = $user['nama_lengkap'] ?? "";
    $last_name = $user['last_name'] ?? ""; // Sesuaikan jika ada kolom last_name
    $email = $user['email'] ?? "";
    $phone = $user['phone'] ?? ""; // Sesuaikan dengan nama kolom yang ada di database
    $status = $user['status'] ?? ""; // Sesuaikan dengan nama kolom yang ada di database
    $bio = $user['bio'] ?? ""; // Sesuaikan dengan nama kolom yang ada di database
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Proses pembaruan data profil
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['logout'])) {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $status = htmlspecialchars($_POST['status']);
    $bio = htmlspecialchars($_POST['bio']);
    
    // Update data profil di database
    try {
        $stmt = $pdo->prepare("UPDATE profile SET nama_lengkap = :first_name, last_name = :last_name, email = :email, phone = :phone, status = :status, bio = :bio WHERE id_customer = :id_customer");
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':bio', $bio);
        $stmt->bindParam(':id_customer', $user_id);
        $stmt->execute();

        echo "<div class='alert alert-success text-center'>Profile updated successfully!</div>";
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
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="headernfooter3.css">
    <style>
        body {
            font-family: "Futura", sans-serif;
            background-color: #f8f8ee;
        }
        header img {
            width: 150px;
        }
        .profile-header img {
            width: 120px;
            border-radius: 50%;
            border: 3px solid #240750;
        }
        .sidebar {
            width: 30%;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .content {
            width: 70%;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .container {
            display: flex;
            gap: 20px;
            margin-top: 20px;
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
    </style>
</head>
<body>
<header>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #240750;">
    <div class="container">
        <a class="navbar-brand" href="homepage.php">
            <img src="Logo4.png" width="150" alt="ReLog Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="homepage.php">Home</a>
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
                    <a class="nav-link" aria-current="page" href="historypage.php">History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="profilepage.php">Profile</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
</header>

<div class="container">
    <div class="sidebar">
    <ul class="list-unstyled">
            <li><a href="profilepage.php" class="btn btn-link">Account</a></li>
        </ul>
    </div>

    <div class="content">
        <div class="profile-header text-center mb-4">
            <img src="gambar/Blank Profile.jpeg" alt="Profile Picture">
            <h2><?= htmlspecialchars($first_name); ?></h2>
        </div>
        <form method="POST" action="">
            <div class="form-group">
                <label>First Name</label>
                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($first_name); ?>">
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($last_name); ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email); ?>">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($phone); ?>">
            </div>
            <div class="form-group">
                <label>Status</label>
                <input type="text" class="form-control" name="status" value="<?= htmlspecialchars($status); ?>">
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea class="form-control" name="bio" rows="4"><?= htmlspecialchars($bio); ?></textarea>
            </div>
            <div class="text-right">
                <button type="submit" class="btn btn-primary">Update</button>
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
</body>
</html>

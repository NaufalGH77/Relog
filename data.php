<?php
// Koneksi ke database
require_once 'Database/config.php';

try {
    // Query untuk mengambil semua data dari tabel admin
    $stmt = $pdo->query("SELECT * FROM profile");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Data Admin</h1>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Nama Lengkap</th>
                    <th>Nomor Handphone</th>
                    <th>Email</th>
                    <th>Password</th>
                    <th>Status</th>
                    <th>Bio</th>
                    <th>Profile Picture</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($admins)): ?>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($admin['id']); ?></td>
                            <td><?php echo htmlspecialchars($admin['first_name']); ?></td>
                            <td><?php echo htmlspecialchars($admin['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($admin['nama_lengkap']); ?></td>
                            <td><?php echo htmlspecialchars($admin['phone_number']); ?></td>
                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                            <td><?php echo htmlspecialchars($admin['password']); ?></td>
                            <td><?php echo htmlspecialchars($admin['status']); ?></td>
                            <td><?php echo htmlspecialchars($admin['bio']); ?></td>
                            <td>
                                <?php if (!empty($admin['profile_pict'])): ?>
                                    <img src="uploads/<?php echo htmlspecialchars($admin['profile_pict']); ?>" alt="Profile Picture" width="50">
                                <?php else: ?>
                                    <span>Not Available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
